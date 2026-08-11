"""
scrapers/mg_kuwait.py
====================
MG Kuwait -- official dealer site. Produces TWO record types:
  * Official_Prices  (new-car trims + starting prices + specs)   -> returned tagged _sheet="Official_Prices"
  * Dealer_Offers    (promotions/campaigns from the offers page) -> tagged _sheet="Dealer_Offers"

The orchestrator routes each row by its "_sheet" tag.

Brand is fixed to "MG" for every vehicle here (brand_fixed in config), which is
exactly the kind of high-confidence fact an official source gives us.

As always: if a price/date is not on the page, we store None -- never a guess.
parse_* methods are fixture-testable offline.
"""

from __future__ import annotations

from urllib.parse import urljoin

from bs4 import BeautifulSoup

from core.schema import empty_row
from core.utils import (clean_text, now_kuwait, parse_int, parse_percentage,
                        parse_price, parse_year)
from .base import BaseScraper, SourceLayoutError


class MGKuwaitScraper(BaseScraper):
    engine = "playwright"

    def scrape(self) -> list[dict]:
        rows: list[dict] = []
        try:
            # ---- official prices (models) ----
            index_url = self.cfg["models_index_url"]
            self.log.info("[mg] models index: %s", index_url)
            index_html = self.get_html(index_url, wait_selector=self.sel("model_card"))
            self.stats.pages_checked += 1
            model_links = self.parse_models_index(index_html, base_url=index_url)

            for name, link in model_links:
                try:
                    mhtml = self.get_html(link, wait_selector=self.sel("detail_name"))
                    self.stats.pages_checked += 1
                    model_rows = self.parse_model_detail(mhtml, url=link, index_name=name)
                    for r in model_rows:
                        rows.append(r)
                        self.stats.records_found += 1
                except SourceLayoutError as exc:
                    self.stats.errors += 1
                    self.stats.note(str(exc))
                except Exception as exc:  # noqa: BLE001
                    self.stats.errors += 1
                    self.stats.note(f"model error {link}: {exc}")

            # ---- offers ----
            offers_url = self.cfg.get("offers_url")
            if offers_url:
                try:
                    ohtml = self.get_html(offers_url, wait_selector=self.sel("offer_card"))
                    self.stats.pages_checked += 1
                    offer_rows = self.parse_offers_page(ohtml, base_url=offers_url)
                    for r in offer_rows:
                        rows.append(r)
                        self.stats.records_found += 1
                except SourceLayoutError as exc:
                    # Offers layout failing shouldn't fail the whole source;
                    # mark PARTIAL and keep official prices.
                    self.stats.source_status = "PARTIAL"
                    self.stats.note(f"offers layout: {exc}")
                except Exception as exc:  # noqa: BLE001
                    self.stats.errors += 1
                    self.stats.note(f"offers error: {exc}")

            if self.stats.records_found == 0:
                self.stats.source_status = "NO_DATA"
        except SourceLayoutError as exc:
            self.stats.source_status = "FAILED"
            self.stats.note(str(exc))
            self.log.error("[mg] LAYOUT FAILURE: %s", exc)
            return []
        except Exception as exc:  # noqa: BLE001
            self.stats.source_status = "FAILED"
            self.stats.note(f"fatal: {exc}")
            self.log.error("[mg] fatal: %s", exc)
            return []
        return rows

    # -- parsing: official prices -------------------------------------------

    def parse_models_index(self, html: str, base_url: str) -> list[tuple[str, str]]:
        soup = BeautifulSoup(html, "lxml")
        san = self.cfg.get("sanity", {})
        cards = self.self_check(
            soup, self.sel("model_card"),
            min_items=san.get("min_cards_per_page", 1),
            context="models index",
        )
        out = []
        for card in cards:
            a = card.select_one(self.sel("model_link")) or card.find("a", href=True)
            name_el = card.select_one(self.sel("model_name"))
            name = clean_text(name_el.get_text(" ", strip=True)) if name_el else None
            if a and a.get("href"):
                out.append((name, urljoin(base_url, a["href"])))
        return list(dict.fromkeys(out))

    def parse_model_detail(self, html: str, url: str, index_name=None) -> list[dict]:
        soup = BeautifulSoup(html, "lxml")
        name_el = soup.select_one(self.sel("detail_name"))
        model_name = clean_text(name_el.get_text(" ", strip=True)) if name_el else index_name
        if not model_name:
            raise SourceLayoutError(f"[mg] no model name on {url}")

        specs = self._extract_specs(soup)
        variant_els = soup.select(self.sel("variant_row"))

        base = self._base_official_row(url, model_name, specs)

        rows = []
        if variant_els:
            for v in variant_els:
                r = dict(base)
                vname_el = v.select_one(self.sel("variant_name"))
                vprice_el = v.select_one(self.sel("variant_price"))
                r["Variant_Raw"] = clean_text(vname_el.get_text(" ", strip=True)) if vname_el else None
                pv, ptext, ptype = parse_price(vprice_el.get_text(" ", strip=True) if vprice_el else None)
                r["Price_KWD"] = pv
                r["Price_Text"] = ptext
                r["Price_Type"] = ptype or "Starting Price"
                self._finalize_price_fields(r)
                rows.append(r)
        else:
            # no explicit trims -> single row using the model-level price
            price_el = soup.select_one(self.sel("detail_price"))
            pv, ptext, ptype = parse_price(price_el.get_text(" ", strip=True) if price_el else None)
            r = dict(base)
            r["Price_KWD"] = pv
            r["Price_Text"] = ptext
            r["Price_Type"] = ptype or "Starting Price"
            self._finalize_price_fields(r)
            rows.append(r)
        return rows

    def _base_official_row(self, url, model_name, specs) -> dict:
        row = empty_row("Official_Prices")
        row["_sheet"] = "Official_Prices"
        row["Vehicle_URL"] = url
        row["Brand_Raw"] = self.cfg.get("brand_fixed", "MG")
        row["Model_Raw"] = model_name
        row["Dealer_Name"] = self.cfg.get("dealer_name")
        row["Dealer_Website"] = self.website
        row["Source_Type"] = "Official Dealer"

        label_map = self.cfg.get("spec_label_map", {})
        for label, value in specs.items():
            key = clean_text(label).lower() if clean_text(label) else ""
            field = label_map.get(key)
            if field:
                row[field] = value
        row["Horsepower_HP"] = parse_int(row.get("Horsepower_HP"))
        row["Torque_NM"] = parse_int(row.get("Torque_NM"))
        row["Seats"] = parse_int(row.get("Seats"))
        return row

    def _finalize_price_fields(self, r: dict):
        if r.get("Price_Type") == "Starting Price":
            r["Starting_Price_KWD"] = r.get("Price_KWD")
        elif r.get("Price_Type") == "Exact Price":
            r["Exact_Price_KWD"] = r.get("Price_KWD")

    # -- parsing: offers -----------------------------------------------------

    def parse_offers_page(self, html: str, base_url: str) -> list[dict]:
        soup = BeautifulSoup(html, "lxml")
        cards = soup.select(self.sel("offer_card"))
        # Offers are optional; if the card selector matches nothing we return []
        # (no offers currently) rather than failing -- but only if the page
        # itself loaded. An empty page with no recognizable structure is caught
        # by the caller. We DO require the page to have a <body>.
        if soup.body is None:
            raise SourceLayoutError("[mg] offers page has no body")

        out = []
        for card in cards:
            row = empty_row("Dealer_Offers")
            row["_sheet"] = "Dealer_Offers"
            row["Brand_Raw"] = self.cfg.get("brand_fixed", "MG")
            row["Dealer_Name"] = self.cfg.get("dealer_name")
            row["Dealer_Website"] = self.website
            row["Source_Type"] = "Official Dealer Promotion"
            row["Date_Collected"] = self.snapshot_date

            title_el = card.select_one(self.sel("offer_title"))
            title = clean_text(title_el.get_text(" ", strip=True)) if title_el else None
            row["Offer_Title"] = title

            desc_el = card.select_one(self.sel("offer_description"))
            desc = clean_text(desc_el.get_text(" ", strip=True)) if desc_el else None
            row["Offer_Description"] = desc

            a = card.select_one(self.sel("offer_link")) or card.find("a", href=True)
            if a and a.get("href"):
                row["Offer_URL"] = urljoin(base_url, a["href"])

            # prices (only if present -- never guess)
            op_el = card.select_one(self.sel("offer_price"))
            np_el = card.select_one(self.sel("offer_normal_price"))
            offer_price, _, _ = parse_price(op_el.get_text(" ", strip=True) if op_el else None)
            normal_price, _, _ = parse_price(np_el.get_text(" ", strip=True) if np_el else None)
            row["Offer_Price_KWD"] = offer_price
            row["Normal_Price_KWD"] = normal_price
            if offer_price is not None and normal_price is not None and normal_price > 0:
                row["Discount_Amount_KWD"] = round(normal_price - offer_price, 3)
                row["Discount_Percentage"] = round((normal_price - offer_price) / normal_price * 100, 1)

            # classify offer type + extract benefits from text
            text_blob = " ".join(filter(None, [title, desc])) or ""
            row["Offer_Type"] = self._classify_offer(text_blob)
            row["Free_Items"] = self._extract_free_items(text_blob)
            row["Discount_Percentage"] = row["Discount_Percentage"] or parse_percentage(text_blob)

            # dates (only if the page states them)
            dates_el = card.select_one(self.sel("offer_dates"))
            if dates_el:
                start, end = self._extract_dates(dates_el.get_text(" ", strip=True))
                row["Offer_Start_Date"] = start
                row["Offer_End_Date"] = end

            out.append(row)
        return out

    def _classify_offer(self, text: str) -> str | None:
        text_l = text.lower()
        for otype, keywords in self.cfg.get("offer_type_keywords", {}).items():
            if any(k.lower() in text_l for k in keywords):
                return otype
        return None

    def _extract_free_items(self, text: str) -> str | None:
        text_l = text.lower()
        items = []
        checks = {
            "Free Insurance": ["free insurance", "تأمين مجاني"],
            "Free Registration": ["free registration", "تسجيل مجاني"],
            "Free Service": ["free service", "خدمة مجانية", "صيانة مجانية"],
            "Free Accessories": ["free accessories", "اكسسوارات مجانية"],
            "Warranty Extension": ["warranty extension", "extended warranty", "تمديد الضمان"],
            "Cashback": ["cashback", "cash back", "كاش باك"],
            "Trade-In Bonus": ["trade-in", "trade in", "استبدال"],
        }
        for label, kws in checks.items():
            if any(k in text_l for k in kws):
                items.append(label)
        return "; ".join(items) if items else None

    def _extract_dates(self, text: str):
        import re
        text = clean_text(text) or ""
        # Only accept explicit YYYY-MM-DD or DD/MM/YYYY; otherwise None (no guess).
        iso = re.findall(r"\d{4}-\d{2}-\d{2}", text)
        dmy = re.findall(r"\d{1,2}/\d{1,2}/\d{4}", text)
        found = iso + dmy
        start = found[0] if len(found) >= 1 else None
        end = found[1] if len(found) >= 2 else None
        return start, end

    # -- shared --------------------------------------------------------------

    def _extract_specs(self, soup) -> dict:
        specs = {}
        for r in soup.select(self.sel("detail_spec_rows")):
            label_el = r.select_one(self.sel("detail_spec_label"))
            value_el = r.select_one(self.sel("detail_spec_value"))
            if label_el and value_el:
                label = clean_text(label_el.get_text(" ", strip=True))
                value = clean_text(value_el.get_text(" ", strip=True))
                if label:
                    specs[label] = value
        return specs
