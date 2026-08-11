"""
tests/test_core.py
=================
Offline unit tests for the parts that MUST be correct regardless of any website:
price/number parsing, normalization, identity/dedup, validation, and the two
scrapers' parse_* methods against saved HTML fixtures.

Run:  python -m pytest tests/ -q      (or)   python tests/test_core.py
"""

from __future__ import annotations

import os
import sys

sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))

from core.utils import (parse_price, parse_int, parse_year, parse_float,
                        parse_percentage, slugify)
from core.normalization import Normalizer
from core.validation import Validator
from core import deduplication as dd

FIX = os.path.join(os.path.dirname(os.path.abspath(__file__)), "fixtures")


def _read(name):
    with open(os.path.join(FIX, name), "r", encoding="utf-8") as fh:
        return fh.read()


# ------------------------------------------------------------------ utils

def test_parse_price_clean():
    assert parse_price("3,250 KD") == (3250.0, None, "Exact Price")

def test_parse_price_starting():
    val, text, ptype = parse_price("Starting from 5,999 KD")
    assert val == 5999.0 and text is None and ptype == "Starting Price"

def test_parse_price_call_us():
    val, text, ptype = parse_price("Call us")
    assert val is None and text == "Call us" and ptype == "Unknown"

def test_parse_price_arabic():
    val, _, _ = parse_price("٥٬٩٩٩")
    assert val == 5999.0

def test_parse_price_empty():
    assert parse_price("") == (None, None, "Unknown")
    assert parse_price(None) == (None, None, "Unknown")

def test_parse_year():
    assert parse_year("2022") == 2022
    assert parse_year("Model 1999") == 1999
    assert parse_year("N/A") is None

def test_parse_int_arabic_and_sep():
    assert parse_int("45,000") == 45000
    assert parse_int("٤٥٬٠٠٠") == 45000
    assert parse_int("no km") is None

def test_parse_float_engine():
    assert parse_float("1.5 L") == 1.5

def test_parse_percentage():
    assert parse_percentage("15% off") == 15.0

def test_slugify():
    assert slugify("MG HS") == "mg-hs"
    assert slugify("MG-HS") == "mg-hs"


# ------------------------------------------------------------ normalization

def test_brand_alias():
    n = Normalizer()
    assert n.brand("مج") == "MG"
    assert n.brand("Morris Garage") == "MG"
    assert n.brand("MG") == "MG"

def test_model_variant_peel():
    n = Normalizer()
    model, variant = n.model_variant("MG", "HS Trophy")
    assert model == "HS"
    assert variant == "Trophy"

def test_model_direct():
    n = Normalizer()
    model, variant = n.model_variant("MG", "ZS", "Comfort")
    assert model == "ZS" and variant == "Comfort"

def test_transmission_arabic():
    n = Normalizer()
    assert n.transmission("اوتوماتيك") == "Automatic"

def test_vehicle_key():
    n = Normalizer()
    assert n.vehicle_key("MG", "HS", "Trophy") == "mg|hs|trophy"


# --------------------------------------------------------------- validation

def test_validation_missing_brand():
    v = Validator()
    row = {"Brand_Normalized": None, "Model_Normalized": "HS", "Price_KWD": 5000}
    r = v.validate_vehicle_row(row)
    assert r.flag == "MISSING_BRAND"
    assert r.confidence == "Low"

def test_validation_price_jump():
    v = Validator()
    row = {"Brand_Normalized": "MG", "Model_Normalized": "HS", "Price_KWD": 8000,
           "Source_Type": "Marketplace - Private Seller"}
    r = v.validate_vehicle_row(row, previous_price=5000)
    assert r.flag == "PRICE_JUMP"

def test_validation_official_high_confidence():
    v = Validator()
    row = {"Brand_Normalized": "MG", "Model_Normalized": "HS", "Price_KWD": 5999,
           "Source_Type": "Official Dealer"}
    r = v.validate_vehicle_row(row)
    assert r.confidence == "High" and r.flag == "OK"


# -------------------------------------------------------------- dedup

def test_find_duplicates():
    rows = [
        {"Record_ID": "A", "Dedup_Key": "k1"},
        {"Record_ID": "B", "Dedup_Key": "k1"},
        {"Record_ID": "C", "Dedup_Key": "k2"},
    ]
    dupes = dd.find_duplicates(rows)
    assert dupes == {"A", "B"}

def test_inconsistent_prices():
    rows = [
        {"Record_ID": "1", "Vehicle_Key": "mg|hs", "Model_Year": 2022, "Condition": "Used", "Price_KWD": 5000},
        {"Record_ID": "2", "Vehicle_Key": "mg|hs", "Model_Year": 2022, "Condition": "Used", "Price_KWD": 5200},
        {"Record_ID": "3", "Vehicle_Key": "mg|hs", "Model_Year": 2022, "Condition": "Used", "Price_KWD": 500},
    ]
    flagged = dd.find_inconsistent_prices(rows)
    assert "3" in flagged


# ------------------------------------------------------ scraper parse (fixtures)

def _make_scraper(cls, key, cfg):
    return cls(key, cfg, {"respect_robots": False, "user_agent": "test"},
               run_id="T", snapshot_date="2026-08-11")

def _load_cfg():
    import yaml
    with open(os.path.join(os.path.dirname(FIX), "..", "config", "sources.yaml"),
              "r", encoding="utf-8") as fh:
        return yaml.safe_load(fh)

def test_opensooq_detail_parse():
    from scrapers.opensooq import OpenSooqScraper
    cfg = _load_cfg()["sources"]["opensooq_kw"]
    s = _make_scraper(OpenSooqScraper, "opensooq_kw", cfg)
    row = s.parse_detail_page(_read("opensooq_detail_1.html"),
                              url="https://kw.opensooq.com/en/search/1001/x")
    assert row["Brand_Raw"] == "MG"
    assert row["Model_Raw"] == "HS Trophy"
    assert row["Price_KWD"] == 3250.0
    assert row["Model_Year"] == 2022
    assert row["Mileage_KM"] == 45000
    assert row["Condition"] == "Used"
    assert row["Listing_ID"] == "1001"

def test_opensooq_showroom_classification():
    from scrapers.opensooq import OpenSooqScraper
    cfg = _load_cfg()["sources"]["opensooq_kw"]
    s = _make_scraper(OpenSooqScraper, "opensooq_kw", cfg)
    row = s.parse_detail_page(_read("opensooq_detail_2.html"),
                              url="https://kw.opensooq.com/en/search/1002/x")
    assert row["Seller_Type"] == "Showroom"
    assert row["Source_Type"] == "Marketplace - Showroom"
    assert row["Price_KWD"] is None            # "اتصل للسعر" -> no invented number
    assert row["Price_Text"] is not None

def test_opensooq_listing_links():
    from scrapers.opensooq import OpenSooqScraper
    cfg = _load_cfg()["sources"]["opensooq_kw"]
    s = _make_scraper(OpenSooqScraper, "opensooq_kw", cfg)
    links = s.parse_listing_page(_read("opensooq_listing.html"),
                                 base_url="https://kw.opensooq.com/en/cars")
    assert len(links) == 5

def test_mg_model_parse():
    from scrapers.mg_kuwait import MGKuwaitScraper
    cfg = _load_cfg()["sources"]["mg_kuwait"]
    s = _make_scraper(MGKuwaitScraper, "mg_kuwait", cfg)
    rows = s.parse_model_detail(_read("mg_model_hs.html"),
                                url="https://www.mgkuwait.com/models/hs")
    assert len(rows) == 3                       # 3 trims
    prices = {r["Variant_Raw"]: r["Price_KWD"] for r in rows}
    assert prices["HS Comfort"] == 5999.0
    assert rows[0]["Horsepower_HP"] == 170
    assert rows[0]["Brand_Raw"] == "MG"

def test_mg_offers_parse():
    from scrapers.mg_kuwait import MGKuwaitScraper
    cfg = _load_cfg()["sources"]["mg_kuwait"]
    s = _make_scraper(MGKuwaitScraper, "mg_kuwait", cfg)
    rows = s.parse_offers_page(_read("mg_offers.html"),
                               base_url="https://www.mgkuwait.com/offers/")
    assert len(rows) == 3
    summer = rows[0]
    assert summer["Offer_Type"] == "Summer"
    assert summer["Normal_Price_KWD"] == 5999.0
    assert summer["Offer_Price_KWD"] == 5499.0
    assert summer["Discount_Amount_KWD"] == 500.0
    assert "Free Insurance" in (summer["Free_Items"] or "")
    assert summer["Offer_End_Date"] == "2026-08-31"


if __name__ == "__main__":
    # allow running without pytest
    fns = [v for k, v in sorted(globals().items()) if k.startswith("test_") and callable(v)]
    passed = 0
    for fn in fns:
        try:
            fn()
            passed += 1
            print(f"PASS {fn.__name__}")
        except Exception as exc:  # noqa: BLE001
            print(f"FAIL {fn.__name__}: {exc}")
    print(f"\n{passed}/{len(fns)} passed")
    sys.exit(0 if passed == len(fns) else 1)
