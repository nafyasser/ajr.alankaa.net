"""
scrapers/opensooq.py
===================
OpenSooq Kuwait -- car classifieds (marketplace).

Structure: JS-rendered listing pages -> per-listing detail pages. We render with
Playwright (configurable), collect card links, then open each detail page and
map its spec table (Arabic/English labels) into our schema via
sources.yaml -> spec_label_map.

Seller typing: OpenSooq mixes private users, dealers and showrooms. We infer the
seller type from badges/keywords (config: dealer_signals) and set Source_Type to
"Marketplace - Private Seller" / "- Dealer" / "- Showroom" accordingly. When we
cannot tell, we default to Private Seller but mark Seller_Type="Unknown" so it is
visible in BI rather than silently assumed.

parse_* methods take HTML strings and are fully unit-testable with fixtures
(tests/fixtures/opensooq_*.html) -- no network needed.
"""

from __future__ import annotations

from urllib.parse import urljoin

from bs4 import BeautifulSoup

from core.schema import empty_row
from core.utils import (clean_text, parse_bool, parse_float, parse_int,
                        parse_price, parse_year)
from .base import BaseScraper, SourceLayoutError


class OpenSooqScraper(BaseScraper):
    engine = "playwright"

    def scrape(self) -> list[dict]:
        rows: list[dict] = []
        max_pages = int(self.d.get("max_pages", 3))
        listing_urls = self.cfg.get("listing_urls", [])
        seen_links: set[str] = set()

        try:
            for template in listing_urls:
                for page_num in range(1, max_pages + 1):
                    url = template.format(page=page_num)
                    self.log.info("[opensooq] listing page: %s", url)
                    html = self.get_html(url, wait_selector=self.sel("listing_card"))
                    self.stats.pages_checked += 1
                    links = self.parse_listing_page(html, base_url=url)
                    if not links:
                        break  # no more results
                    for link in links:
                        seen_links.add(link)

            for link in sorted(seen_links):
                try:
                    dhtml = self.get_html(link, wait_selector=self.sel("detail_title"))
                    row = self.parse_detail_page(dhtml, url=link)
                    if row:
                        rows.append(row)
                        self.stats.records_found += 1
                except SourceLayoutError as exc:
                    self.stats.errors += 1
                    self.stats.note(str(exc))
                except Exception as exc:  # noqa: BLE001
                    self.stats.errors += 1
                    self.stats.note(f"detail error {link}: {exc}")

            if self.stats.records_found == 0 and self.stats.pages_checked > 0:
                self.stats.source_status = "NO_DATA"
        except SourceLayoutError as exc:
            self.stats.source_status = "FAILED"
            self.stats.note(str(exc))
            self.log.error("[opensooq] LAYOUT FAILURE: %s", exc)
            return []
        except Exception as exc:  # noqa: BLE001
            self.stats.source_status = "FAILED"
            self.stats.note(f"fatal: {exc}")
            self.log.error("[opensooq] fatal: %s", exc)
            return []

        return rows

    # -- parsing (fixture-testable) -----------------------------------------

    def parse_listing_page(self, html: str, base_url: str) -> list[str]:
        soup = BeautifulSoup(html, "lxml")
        san = self.cfg.get("sanity", {})
        cards = self.self_check(
            soup, self.sel("listing_card"),
            min_items=san.get("min_cards_per_page", 1),
            context="listing page",
        )
        links = []
        for card in cards:
            a = card.select_one(self.sel("card_link")) or card.find("a", href=True)
            if a and a.get("href"):
                links.append(urljoin(base_url, a["href"]))
        return list(dict.fromkeys(links))  # de-dupe, keep order

    def parse_detail_page(self, html: str, url: str) -> dict | None:
        soup = BeautifulSoup(html, "lxml")
        title_el = soup.select_one(self.sel("detail_title"))
        if title_el is None:
            raise SourceLayoutError(f"[opensooq] no detail title on {url}")

        row = empty_row("Market_Listings")
        row["Listing_URL"] = url
        row["Listing_ID"] = self._extract_listing_id(url, soup)

        # spec table -> raw fields
        specs = self._extract_specs(soup)
        label_map = self.cfg.get("spec_label_map", {})
        for label, value in specs.items():
            field = label_map.get(clean_text(label).lower() if clean_text(label) else "")
            if field:
                row[field] = value

        # price
        price_el = soup.select_one(self.sel("detail_price"))
        price_val, price_text, price_type = parse_price(
            price_el.get_text(" ", strip=True) if price_el else None)
        row["Price_KWD"] = price_val
        row["Price_Text"] = price_text
        row["Price_Type"] = price_type

        # numeric coercions on raw fields (never invent)
        row["Model_Year"] = parse_year(row.get("Model_Year"))
        row["Mileage_KM"] = parse_int(row.get("Mileage_KM"))
        row["Engine_Size_L"] = parse_float(row.get("Engine_Size_L"))

        # condition
        row["Condition"] = self._normalize_condition(row.get("Condition"))

        # seller + type
        seller_name = self._text(soup, "detail_seller_name")
        badge = self._text(soup, "detail_seller_badge")
        row["Seller_Name"] = seller_name
        seller_type, source_type = self._classify_seller(seller_name, badge, soup)
        row["Seller_Type"] = seller_type
        row["Source_Type"] = source_type

        # location / description / date
        row["Location"] = self._text(soup, "detail_location")
        row["Description"] = self._text(soup, "detail_description")
        row["Listing_Date"] = self._text(soup, "detail_date")

        # financing hint from description (kept as raw text signal, no invented numbers)
        desc = row.get("Description") or ""
        if any(k in desc.lower() for k in ("installment", "monthly", "تقسيط", "قسط")):
            row["Financing_Available"] = True

        # If we parsed a title but almost nothing else, mark parse suspect via title fallback
        if not row.get("Brand_Raw") and title_el:
            row["Brand_Raw"] = None  # leave for normalization from title if you extend
        return row

    # -- helpers -------------------------------------------------------------

    def _extract_specs(self, soup) -> dict:
        specs = {}
        rows = soup.select(self.sel("detail_spec_rows"))
        for r in rows:
            label_el = r.select_one(self.sel("detail_spec_label"))
            value_el = r.select_one(self.sel("detail_spec_value"))
            if label_el and value_el:
                label = clean_text(label_el.get_text(" ", strip=True))
                value = clean_text(value_el.get_text(" ", strip=True))
                if label:
                    specs[label] = value
        return specs

    def _extract_listing_id(self, url: str, soup) -> str | None:
        import re
        # OpenSooq detail URLs look like /en/search/<id>/<slug>
        m = re.search(r"/search/(\d+)", url)
        if m:
            return m.group(1)
        # fallback: last long numeric run in the path
        m = re.search(r"/(\d{4,})(?:[/?#]|$)", url)
        return m.group(1) if m else None

    def _text(self, soup, sel_name) -> str | None:
        el = soup.select_one(self.sel(sel_name))
        return clean_text(el.get_text(" ", strip=True)) if el else None

    def _normalize_condition(self, raw):
        c = (clean_text(raw) or "").lower()
        if not c:
            return None
        if any(t in c for t in ("new", "جديد", "زيرو", "0 km", "brand new")):
            return "New"
        if any(t in c for t in ("used", "مستعمل")):
            return "Used"
        return None

    def _classify_seller(self, seller_name, badge, soup):
        signals = [s.lower() for s in self.cfg.get("dealer_signals", [])]
        haystack = " ".join(filter(None, [
            (seller_name or "").lower(), (badge or "").lower()])).strip()
        default_type = self.cfg.get("source_type_default", "Marketplace - Private Seller")

        if badge and any(w in (badge or "").lower() for w in ("showroom", "معرض")):
            return "Showroom", "Marketplace - Showroom"
        if any(sig in haystack for sig in signals):
            if any(w in haystack for w in ("showroom", "معرض", "gallery", "معارض")):
                return "Showroom", "Marketplace - Showroom"
            return "Dealer", "Marketplace - Dealer"
        if seller_name:
            return "Private User", "Marketplace - Private Seller"
        # cannot tell
        return "Unknown", default_type
