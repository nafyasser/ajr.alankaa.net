"""
tools/validation_sample.py
=========================
Accuracy is measured, not assumed. This tool draws a manual-validation sample
from the latest snapshot so a human can compare scraped values against the live
website, field by field, before a source is trusted for production.

It writes a CSV with, per requirement, ~20 marketplace listings + ~10 official
vehicles, each with the scraped value AND an empty "Correct_(Y/N)" column per
field. You open each Listing_URL / Vehicle_URL, tick Y/N, then run
validation_score.py to get the accuracy %.

Usage:
    python tools/validation_sample.py                 # 20 market + 10 official
    python tools/validation_sample.py --market 30 --official 15
"""

from __future__ import annotations

import argparse
import csv
import os
import sys

sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))

from storage.store import HistoryStore  # noqa: E402

OUT_DIR = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "output")

MARKET_FIELDS = ["Brand_Normalized", "Model_Normalized", "Variant_Normalized",
                 "Model_Year", "Price_KWD", "Mileage_KM", "Seller_Type", "Condition"]
OFFICIAL_FIELDS = ["Brand_Normalized", "Model_Normalized", "Variant_Normalized",
                   "Price_KWD", "Price_Type", "Horsepower_HP", "Fuel_Type_Normalized"]


def _latest_active(store, sheet):
    latest = store.latest_by_record(sheet)
    return [r for r in latest.values() if r.get("Status") == "Active"]


def _even_sample(rows, n):
    """Spread the sample across the list rather than taking the first n."""
    if len(rows) <= n:
        return rows
    step = len(rows) / n
    return [rows[int(i * step)] for i in range(n)]


def build_sample(market_n=20, official_n=10):
    store = HistoryStore()
    rows_out = []

    market = _even_sample(_latest_active(store, "Market_Listings"), market_n)
    for r in market:
        for f in MARKET_FIELDS:
            rows_out.append({
                "Sheet": "Market_Listings", "Record_ID": r.get("Record_ID"),
                "URL": r.get("Listing_URL"), "Field": f,
                "Scraped_Value": r.get(f), "Correct_(Y/N)": "", "Correct_Value_If_No": "",
            })

    official = _even_sample(_latest_active(store, "Official_Prices"), official_n)
    for r in official:
        for f in OFFICIAL_FIELDS:
            rows_out.append({
                "Sheet": "Official_Prices", "Record_ID": r.get("Record_ID"),
                "URL": r.get("Vehicle_URL"), "Field": f,
                "Scraped_Value": r.get(f), "Correct_(Y/N)": "", "Correct_Value_If_No": "",
            })

    os.makedirs(OUT_DIR, exist_ok=True)
    out_path = os.path.join(OUT_DIR, "validation_sample.csv")
    with open(out_path, "w", encoding="utf-8-sig", newline="") as fh:
        writer = csv.DictWriter(fh, fieldnames=[
            "Sheet", "Record_ID", "URL", "Field", "Scraped_Value",
            "Correct_(Y/N)", "Correct_Value_If_No"])
        writer.writeheader()
        writer.writerows(rows_out)
    print(f"Wrote {len(rows_out)} checks ({len(market)} market + {len(official)} "
          f"official records) -> {out_path}")
    print("Open each URL, fill Correct_(Y/N), then run tools/validation_score.py")
    return out_path


if __name__ == "__main__":
    ap = argparse.ArgumentParser()
    ap.add_argument("--market", type=int, default=20)
    ap.add_argument("--official", type=int, default=10)
    args = ap.parse_args()
    build_sample(args.market, args.official)
