"""
main.py -- Kuwait Car Market Intelligence orchestrator / CLI
===========================================================

Pipeline (per run == one Snapshot_Date):

    load config
      -> for each enabled source: scrape() -> raw rows
      -> normalize (brand/model/variant/colors/...), stamp Vehicle_Key
      -> assign stable Record_ID + Dedup_Key + lineage
      -> merge lifecycle from history store (First/Last_Seen, prev price)
      -> validate -> Quality_Flag / Data_Confidence / Data_Quality rows
      -> cross-checks (duplicates, inconsistent prices, brand/model mismatch)
      -> append this snapshot to the append-only store
      -> carry forward disappeared records as Inactive
    export full history -> output/kuwait_car_market_YYYY-MM-DD.xlsx

Usage:
    python main.py run                 # live scrape all enabled sources
    python main.py run --only mg_kuwait
    python main.py demo                # offline: build from tests/fixtures (no network)
    python main.py export              # re-export Excel from the current store

`demo` is what proves the whole pipeline works without network access: it feeds
saved HTML fixtures through the SAME parse + normalize + validate + export code.
"""

from __future__ import annotations

import argparse
import os
import sys

import yaml

from core.deduplication import (find_duplicates, find_inconsistent_prices,
                                marketplace_dedup_key, marketplace_record_id,
                                official_dedup_key, official_record_id,
                                offer_dedup_key, offer_record_id)
from core.logger import RunLogger, get_logger
from core.normalization import Normalizer
from core.schema import SHEETS, empty_row
from core.utils import now_kuwait, slugify
from core.validation import Validator, brand_model_consistency
from export.excel_exporter import export_workbook
from scrapers import get_scraper_class
from storage.store import HistoryStore

BASE = os.path.dirname(os.path.abspath(__file__))
CONFIG = os.path.join(BASE, "config", "sources.yaml")
OUT_DIR = os.path.join(BASE, "output")
FIXTURES = os.path.join(BASE, "tests", "fixtures")

FACT_SHEETS = ("Market_Listings", "Official_Prices", "Dealer_Offers")


def load_config(path=CONFIG) -> dict:
    with open(path, "r", encoding="utf-8") as fh:
        return yaml.safe_load(fh)


class Pipeline:
    def __init__(self, config: dict):
        self.config = config
        self.defaults = config.get("defaults", {})
        self.norm = Normalizer()
        self.validator = Validator(config.get("validation"))
        self.store = HistoryStore()
        self.log = get_logger()
        self.snapshot_date = now_kuwait().strftime("%Y-%m-%d")
        self.run_id = "RUN-" + now_kuwait().strftime("%Y%m%d-%H%M%S")
        self.run_logger = RunLogger(self.run_id, self.snapshot_date)
        # collected current-run rows by sheet
        self.current: dict[str, list[dict]] = {s: [] for s in FACT_SHEETS}
        self.source_status: dict[str, str] = {}

    # ------------------------------------------------------------------ run

    def run(self, only: list[str] | None = None, raw_rows_by_source=None):
        """Execute the run. If raw_rows_by_source is given (demo), skip network
        and use those raw rows instead of calling scrape()."""
        for key, scfg in self.config.get("sources", {}).items():
            if only and key not in only:
                continue
            if not scfg.get("enabled", False):
                continue
            self.log.info("=== Source: %s ===", key)
            scraper = self._build_scraper(key, scfg)
            try:
                if raw_rows_by_source is not None:
                    raw_rows = raw_rows_by_source.get(key, [])
                    scraper.stats.records_found = len(raw_rows)
                    scraper.stats.pages_checked = 1
                else:
                    raw_rows = scraper.scrape()
            except Exception as exc:  # noqa: BLE001
                scraper.stats.source_status = "FAILED"
                scraper.stats.note(f"unhandled: {exc}")
                raw_rows = []

            self.source_status[key] = scraper.stats.source_status
            if scraper.stats.source_status in ("FAILED", "BLOCKED"):
                self.log.error("Source %s status=%s -> rows discarded",
                               key, scraper.stats.source_status)
                self.run_logger.add_source_stats(scraper.stats)
                continue

            self._ingest(key, scfg, raw_rows)
            self.run_logger.add_source_stats(scraper.stats)

        self._postprocess()
        self._persist()
        return self.export()

    def _build_scraper(self, key, scfg):
        cls = get_scraper_class(scfg["scraper"])
        return cls(key, scfg, self.defaults, run_id=self.run_id,
                   snapshot_date=self.snapshot_date, run_logger=self.run_logger)

    # -------------------------------------------------------------- ingest

    def _ingest(self, key, scfg, raw_rows):
        for raw in raw_rows:
            sheet = raw.get("_sheet", "Market_Listings")
            row = self._enrich(key, scfg, raw, sheet)
            self.current[sheet].append(row)

    def _enrich(self, key, scfg, raw, sheet) -> dict:
        """Normalize + stamp identity + lineage on one raw row."""
        row = empty_row(sheet)
        for k, v in raw.items():
            if k in row:
                row[k] = v

        # --- normalization (keep raw, add normalized) ---
        brand_n = self.norm.brand(row.get("Brand_Raw"))
        model_n, variant_n = self.norm.model_variant(
            brand_n, row.get("Model_Raw"), row.get("Variant_Raw"))
        row["Brand_Normalized"] = brand_n
        row["Model_Normalized"] = model_n
        row["Variant_Normalized"] = variant_n

        if "Transmission_Raw" in row:
            row["Transmission_Normalized"] = self.norm.transmission(row.get("Transmission_Raw"))
        if "Fuel_Type_Raw" in row:
            row["Fuel_Type_Normalized"] = self.norm.fuel_type(row.get("Fuel_Type_Raw"))
        if "Body_Type_Raw" in row:
            row["Body_Type_Normalized"] = self.norm.body_type(row.get("Body_Type_Raw"))
        if "Exterior_Color_Raw" in row:
            row["Exterior_Color_Normalized"] = self.norm.color(row.get("Exterior_Color_Raw"))
        if "Interior_Color_Raw" in row:
            row["Interior_Color_Normalized"] = self.norm.color(row.get("Interior_Color_Raw"))
        if "Specs_Region" in row and row.get("Specs_Region"):
            row["Specs_Region"] = self.norm.specs_region(row.get("Specs_Region")) or row["Specs_Region"]

        row["Vehicle_Key"] = self.norm.vehicle_key(brand_n, model_n, variant_n)

        # --- identity ---
        if sheet == "Market_Listings":
            row["Record_ID"] = marketplace_record_id(
                scfg.get("display_name", key), row.get("Listing_ID"), row.get("Listing_URL"))
            row["Dedup_Key"] = marketplace_dedup_key({**row, "Source_Name": scfg.get("display_name", key)})
        elif sheet == "Official_Prices":
            row["Record_ID"] = official_record_id(
                row.get("Dealer_Name"), brand_n, model_n, variant_n, row.get("Model_Year"))
            row["Dedup_Key"] = official_dedup_key(row)
        else:  # Dealer_Offers
            row["Record_ID"] = offer_record_id(
                row.get("Dealer_Name"), brand_n, model_n, variant_n,
                row.get("Offer_Title"), row.get("Offer_URL"))
            row["Dedup_Key"] = offer_dedup_key(row)

        # --- lineage ---
        now = now_kuwait()
        row["Snapshot_Date"] = self.snapshot_date
        row["Run_ID"] = self.run_id
        row["Scrape_Date"] = now.strftime("%Y-%m-%d")
        row["Scrape_Time"] = now.strftime("%H:%M:%S")
        row["Status"] = "Active"
        row["Source_Name"] = scfg.get("display_name", key)
        row["Source_Type"] = row.get("Source_Type") or scfg.get("source_type_default")
        row["Source_URL"] = scfg.get("website")

        row.pop("_sheet", None)
        return row

    # ---------------------------------------------------------- postprocess

    def _postprocess(self):
        models_by_brand = self.norm.models_by_brand
        for sheet in FACT_SHEETS:
            rows = self.current[sheet]
            if not rows:
                continue

            # lifecycle from history
            first_seen = self.store.first_seen_map(sheet)
            for row in rows:
                rid = row["Record_ID"]
                row["First_Seen_Date"] = first_seen.get(rid, self.snapshot_date)
                row["Last_Seen_Date"] = self.snapshot_date

            # duplicates + inconsistent prices (within snapshot)
            dup_ids = find_duplicates(rows)
            inconsistent = find_inconsistent_prices(rows) if sheet == "Market_Listings" else set()

            for row in rows:
                prev_price = self.store.previous_price(sheet, row["Record_ID"], self.snapshot_date)
                if sheet == "Dealer_Offers":
                    qr = self.validator.validate_offer_row(row)
                else:
                    qr = self.validator.validate_vehicle_row(row, previous_price=prev_price)

                # cross checks -> extra issues
                if row["Record_ID"] in dup_ids:
                    qr.add("Dedup_Key", "POSSIBLE_DUPLICATE", "WARN",
                           "Another record shares this natural key", row.get("Dedup_Key"))
                if row["Record_ID"] in inconsistent:
                    qr.add("Price_KWD", "INCONSISTENT_PRICE", "WARN",
                           "Price deviates strongly from peers for same vehicle", row.get("Price_KWD"))
                mismatch = brand_model_consistency(row, models_by_brand)
                if mismatch:
                    qr.add("Model_Normalized", mismatch[0], "ERROR", mismatch[1],
                           row.get("Model_Normalized"))

                qr.finalize()
                row["Quality_Flag"] = qr.flag
                row["Quality_Issue"] = getattr(qr, "combined_message", None)
                row["Data_Confidence"] = qr.confidence

                # emit per-issue Data_Quality rows
                for field, flag, severity, msg, value in qr.issues:
                    self.run_logger.add_quality_issue(
                        sheet=sheet, record_id=row["Record_ID"], dedup_key=row.get("Dedup_Key"),
                        brand=row.get("Brand_Normalized"), model=row.get("Model_Normalized"),
                        field=field, flag=flag, message=msg, severity=severity, value=value,
                        source_name=row.get("Source_Name"),
                        url=row.get("Listing_URL") or row.get("Vehicle_URL") or row.get("Offer_URL"))

    # ------------------------------------------------------------- persist

    def _persist(self):
        for sheet in FACT_SHEETS:
            rows = self.current[sheet]
            active_ids = {r["Record_ID"] for r in rows}

            # Only carry-forward Inactive for sources we actually scraped OK this
            # run (don't mark everything inactive when running --only one source).
            scraped_sources = {r["Source_Name"] for r in rows}
            if rows:
                self.store.append_snapshot(sheet, rows)

            # inactive carry-forward limited to scraped sources
            carry = self.store.build_inactive_carryforward(
                sheet, active_ids, self.snapshot_date, self.run_id)
            carry = [c for c in carry if c.get("Source_Name") in scraped_sources]
            if carry:
                self.store.append_snapshot(sheet, carry)
                for st in self.run_logger.scraping_rows:
                    pass  # inactive count is informational; kept simple here
                self.log.info("[%s] carried forward %d inactive records", sheet, len(carry))

        # persist audit logs (append-only)
        self._append_jsonl("scraping_log.jsonl", self.run_logger.scraping_rows)
        self._append_jsonl("data_quality.jsonl", self.run_logger.quality_rows)

    def _append_jsonl(self, name, rows):
        import json
        path = os.path.join(self.store.data_dir, name)
        with open(path, "a", encoding="utf-8") as fh:
            for r in rows:
                fh.write(json.dumps(r, ensure_ascii=False, default=str) + "\n")

    def _read_jsonl(self, name):
        import json
        path = os.path.join(self.store.data_dir, name)
        if not os.path.exists(path):
            return []
        out = []
        with open(path, "r", encoding="utf-8") as fh:
            for line in fh:
                line = line.strip()
                if line:
                    out.append(json.loads(line))
        return out

    # -------------------------------------------------------------- export

    def export(self) -> str:
        sheet_data: dict[str, list[dict]] = {}
        # fact tables = full history from the store (enables trends in Power BI)
        for sheet in FACT_SHEETS:
            sheet_data[sheet] = self.store.load_all(sheet)
        sheet_data["Vehicle_Master"] = self._build_vehicle_master()
        sheet_data["Sources"] = self._build_sources()
        sheet_data["Scraping_Log"] = self._read_jsonl("scraping_log.jsonl")
        sheet_data["Data_Quality"] = self._read_jsonl("data_quality.jsonl")

        out_path = os.path.join(OUT_DIR, f"kuwait_car_market_{self.snapshot_date}.xlsx")
        export_workbook(sheet_data, out_path)
        self.log.info("Exported workbook -> %s", out_path)
        self._print_summary(sheet_data, out_path)
        return out_path

    def _build_vehicle_master(self):
        seen = {}
        sources_per_vehicle = {}
        for sheet in FACT_SHEETS:
            for row in self.store.load_all(sheet):
                vk = row.get("Vehicle_Key")
                if not vk:
                    continue
                sd = row.get("Snapshot_Date")
                rec = seen.get(vk)
                if rec is None:
                    seen[vk] = {
                        "Vehicle_Key": vk,
                        "Brand": row.get("Brand_Normalized"),
                        "Model": row.get("Model_Normalized"),
                        "Variant": row.get("Variant_Normalized"),
                        "Body_Type": row.get("Body_Type_Normalized")
                        or self.norm.body_for_model(row.get("Brand_Normalized"), row.get("Model_Normalized")),
                        "Segment": self.norm.segment_for(row.get("Brand_Normalized"), row.get("Model_Normalized")),
                        "Country_Of_Origin": None,
                        "First_Seen_Date": sd,
                        "Last_Seen_Date": sd,
                    }
                    sources_per_vehicle[vk] = set()
                else:
                    if sd and (rec["First_Seen_Date"] is None or sd < rec["First_Seen_Date"]):
                        rec["First_Seen_Date"] = sd
                    if sd and (rec["Last_Seen_Date"] is None or sd > rec["Last_Seen_Date"]):
                        rec["Last_Seen_Date"] = sd
                    if not rec.get("Body_Type") and row.get("Body_Type_Normalized"):
                        rec["Body_Type"] = row.get("Body_Type_Normalized")
                sources_per_vehicle[vk].add(row.get("Source_Name"))
        for vk, rec in seen.items():
            rec["Seen_In_Sources"] = len(sources_per_vehicle.get(vk, ()))
        return sorted(seen.values(), key=lambda r: (r["Brand"] or "", r["Model"] or ""))

    def _build_sources(self):
        rows = []
        for i, (key, scfg) in enumerate(self.config.get("sources", {}).items(), start=1):
            rows.append({
                "Source_ID": f"SRC-{i:03d}",
                "Source_Name": scfg.get("display_name", key),
                "Source_Type": scfg.get("source_type_default"),
                "Source_Category": scfg.get("category"),
                "Source_Website": scfg.get("website"),
                "Country": scfg.get("country", "Kuwait"),
                "Robots_Allowed": "Unknown",
                "Enabled": scfg.get("enabled", False),
                "Last_Scraped_Date": self.snapshot_date if key in self.source_status else None,
                "Last_Scrape_Status": self.source_status.get(key),
                "Notes": None,
            })
        return rows

    def _print_summary(self, sheet_data, out_path):
        line = "=" * 64
        print(f"\n{line}\nRUN SUMMARY  ({self.run_id}, snapshot {self.snapshot_date})\n{line}")
        for sheet in SHEETS:
            print(f"  {sheet:<18}: {len(sheet_data.get(sheet, [])):>6} rows")
        # quality breakdown of current run
        flags = {}
        for sheet in FACT_SHEETS:
            for row in self.current[sheet]:
                flags[row.get("Quality_Flag")] = flags.get(row.get("Quality_Flag"), 0) + 1
        if flags:
            print("  --- current-run quality flags ---")
            for flag, n in sorted(flags.items(), key=lambda x: -x[1]):
                print(f"    {flag:<22}: {n}")
        print(f"  Source status: {self.source_status}")
        print(f"  Workbook: {out_path}\n{line}\n")


# ----------------------------------------------------------------- demo

def _demo_raw_rows(config) -> dict:
    """Build raw rows by running the parse_* methods on saved HTML fixtures.

    Proves the pipeline end-to-end with NO network. Fixtures live in
    tests/fixtures/. Missing fixtures are skipped with a warning.
    """
    log = get_logger()
    out = {}

    def read(name):
        path = os.path.join(FIXTURES, name)
        if not os.path.exists(path):
            log.warning("fixture missing: %s", name)
            return None
        with open(path, "r", encoding="utf-8") as fh:
            return fh.read()

    # OpenSooq: parse listing page for links, then each detail fixture
    scfg = config["sources"]["opensooq_kw"]
    cls = get_scraper_class(scfg["scraper"])
    scraper = cls("opensooq_kw", scfg, config.get("defaults", {}),
                  run_id="DEMO", snapshot_date="DEMO")
    rows = []
    for i in (1, 2, 3):
        html = read(f"opensooq_detail_{i}.html")
        if html:
            try:
                rows.append(scraper.parse_detail_page(html, url=f"https://kw.opensooq.com/en/search/{1000+i}/demo"))
            except Exception as exc:  # noqa: BLE001
                log.warning("opensooq fixture %s parse failed: %s", i, exc)
    out["opensooq_kw"] = rows

    # MG Kuwait: model detail fixtures + offers fixture
    mcfg = config["sources"]["mg_kuwait"]
    mcls = get_scraper_class(mcfg["scraper"])
    mscraper = mcls("mg_kuwait", mcfg, config.get("defaults", {}),
                    run_id="DEMO", snapshot_date="DEMO")
    mrows = []
    for name in ("mg_model_hs.html", "mg_model_zs.html"):
        html = read(name)
        if html:
            try:
                mrows.extend(mscraper.parse_model_detail(html, url=f"https://www.mgkuwait.com/models/{name}", index_name=None))
            except Exception as exc:  # noqa: BLE001
                log.warning("mg fixture %s parse failed: %s", name, exc)
    offers = read("mg_offers.html")
    if offers:
        try:
            mrows.extend(mscraper.parse_offers_page(offers, base_url="https://www.mgkuwait.com/offers/"))
        except Exception as exc:  # noqa: BLE001
            log.warning("mg offers fixture parse failed: %s", exc)
    out["mg_kuwait"] = mrows
    return out


# ----------------------------------------------------------------- CLI

def main(argv=None):
    parser = argparse.ArgumentParser(description="Kuwait Car Market Intelligence")
    sub = parser.add_subparsers(dest="cmd", required=True)

    p_run = sub.add_parser("run", help="live scrape enabled sources")
    p_run.add_argument("--only", nargs="*", help="limit to these source keys")

    sub.add_parser("demo", help="offline pipeline run using tests/fixtures")
    sub.add_parser("export", help="re-export Excel from current store")

    args = parser.parse_args(argv)
    config = load_config()

    if args.cmd == "run":
        pipe = Pipeline(config)
        pipe.run(only=args.only)
    elif args.cmd == "demo":
        pipe = Pipeline(config)
        raw = _demo_raw_rows(config)
        pipe.run(raw_rows_by_source=raw)
    elif args.cmd == "export":
        pipe = Pipeline(config)
        pipe.export()
    return 0


if __name__ == "__main__":
    sys.exit(main())
