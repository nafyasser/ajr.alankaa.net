"""
scrapers/base.py
===============
BaseScraper: the contract every source scraper follows, plus shared plumbing
for polite, robots-respecting fetching.

Key ideas
---------
1. FETCH and PARSE are separated. `fetch_*` gets HTML; `parse_*` turns HTML
   into rows. Parsing is therefore unit-testable against saved HTML fixtures
   with ZERO network -- which is how we validate accuracy offline.

2. FAIL LOUD. `self_check(html)` must pass before any parsing. If the page shape
   changed (selectors match nothing / too few cards), the scraper raises
   SourceLayoutError; the orchestrator records Source_Status=FAILED and drops
   the source's rows. We never emit half-parsed columns.

3. POLITE. robots.txt is honoured, requests are rate-limited and retried with
   backoff, and a descriptive User-Agent is sent.

Subclasses implement:
    engine            -> "requests" | "playwright"
    scrape()          -> yields raw dict rows (schema-shaped) + fills stats
The base provides: robots check, http get, playwright get, rate limiting.
"""

from __future__ import annotations

import time
import urllib.robotparser
from abc import ABC, abstractmethod
from urllib.parse import urlparse

from core.logger import SourceRunStats, get_logger
from core.utils import now_kuwait


class SourceLayoutError(RuntimeError):
    """Raised when a page does not match the expected shape (site changed)."""


class SourceBlockedError(RuntimeError):
    """Raised when the network/proxy or the site blocks access."""


class BaseScraper(ABC):
    engine = "requests"   # override in subclass

    def __init__(self, key: str, cfg: dict, defaults: dict, *, run_id: str,
                 snapshot_date: str, run_logger=None):
        self.key = key
        self.cfg = cfg
        self.d = {**defaults, **cfg}            # per-source overrides defaults
        self.run_id = run_id
        self.snapshot_date = snapshot_date
        self.run_logger = run_logger
        self.log = get_logger()
        self.stats = SourceRunStats(
            run_id=run_id,
            source_name=cfg.get("display_name", key),
            source_type=cfg.get("source_type_default", "Marketplace - Private Seller"),
            snapshot_date=snapshot_date,
            start_time=now_kuwait().strftime("%Y-%m-%d %H:%M:%S"),
        )
        self._robots = None
        self._last_request_ts = 0.0
        self._session = None

    # -- config helpers ------------------------------------------------------

    @property
    def website(self) -> str:
        return self.cfg["website"]

    def sel(self, name: str) -> str:
        return self.cfg.get("selectors", {}).get(name, "")

    def rate_limit(self) -> float:
        return float(self.d.get("rate_limit_seconds", 3.0))

    # -- robots --------------------------------------------------------------

    def _robots_parser(self):
        if self._robots is not None:
            return self._robots
        robots_url = f"{urlparse(self.website).scheme}://{urlparse(self.website).netloc}/robots.txt"
        rp = urllib.robotparser.RobotFileParser()
        rp.set_url(robots_url)
        try:
            rp.read()
        except Exception as exc:                # noqa: BLE001
            self.log.warning("Could not read robots.txt for %s: %s", self.key, exc)
            rp = None
        self._robots = rp
        return rp

    def robots_allows(self, url: str) -> bool:
        if not self.d.get("respect_robots", True):
            return True
        rp = self._robots_parser()
        if rp is None:
            # Unknown robots -> be conservative but not blocking; caller records it.
            return True
        return rp.can_fetch(self.d.get("user_agent", "*"), url)

    # -- rate limiting -------------------------------------------------------

    def _throttle(self):
        elapsed = time.monotonic() - self._last_request_ts
        wait = self.rate_limit() - elapsed
        if wait > 0:
            time.sleep(wait)
        self._last_request_ts = time.monotonic()

    # -- fetching (static) ---------------------------------------------------

    def http_get(self, url: str) -> str:
        import requests
        from tenacity import (retry, stop_after_attempt, wait_exponential,
                              retry_if_exception_type)

        if not self.robots_allows(url):
            raise SourceBlockedError(f"robots.txt disallows {url}")

        if self._session is None:
            self._session = requests.Session()
            self._session.headers.update({"User-Agent": self.d["user_agent"]})

        @retry(
            stop=stop_after_attempt(int(self.d.get("max_retries", 3))),
            wait=wait_exponential(multiplier=float(self.d.get("retry_backoff_seconds", 2))),
            retry=retry_if_exception_type(requests.RequestException),
            reraise=True,
        )
        def _do():
            self._throttle()
            resp = self._session.get(url, timeout=self.d.get("request_timeout_seconds", 30))
            resp.raise_for_status()
            return resp.text

        return _do()

    # -- fetching (dynamic) --------------------------------------------------

    def playwright_get(self, url: str, wait_selector: str | None = None) -> str:
        """Render `url` with a headless browser and return the HTML.

        Requires: pip install playwright && python -m playwright install chromium
        """
        if not self.robots_allows(url):
            raise SourceBlockedError(f"robots.txt disallows {url}")
        try:
            from playwright.sync_api import sync_playwright
        except ImportError as exc:  # pragma: no cover
            raise SourceBlockedError(
                "Playwright not installed. Run: pip install playwright && "
                "python -m playwright install chromium"
            ) from exc

        self._throttle()
        with sync_playwright() as p:
            browser = p.chromium.launch(headless=self.d.get("headless", True))
            try:
                page = browser.new_page(user_agent=self.d["user_agent"])
                page.set_default_timeout(self.d.get("request_timeout_seconds", 30) * 1000)
                page.goto(url, wait_until="domcontentloaded")
                if wait_selector:
                    try:
                        page.wait_for_selector(wait_selector, timeout=10000)
                    except Exception:            # noqa: BLE001
                        pass  # self_check will catch a truly broken page
                html = page.content()
            finally:
                browser.close()
        return html

    def get_html(self, url: str, wait_selector: str | None = None) -> str:
        if self.engine == "playwright":
            return self.playwright_get(url, wait_selector)
        return self.http_get(url)

    # -- self check (fail loud) ---------------------------------------------

    def self_check(self, soup, container_selector: str, min_items: int, context: str):
        """Raise SourceLayoutError if the page doesn't look as expected."""
        found = soup.select(container_selector) if container_selector else []
        if len(found) < min_items:
            raise SourceLayoutError(
                f"[{self.key}] {context}: expected >= {min_items} items for "
                f"selector '{container_selector}', found {len(found)}. "
                f"Site layout likely changed -- refusing to emit possibly-wrong data."
            )
        return found

    # -- contract ------------------------------------------------------------

    @abstractmethod
    def scrape(self) -> list[dict]:
        """Run the scrape and return schema-shaped rows.

        Must update self.stats (records_found, pages_checked, source_status...).
        On layout failure, set self.stats.source_status = 'FAILED' and return [].
        """
        raise NotImplementedError
