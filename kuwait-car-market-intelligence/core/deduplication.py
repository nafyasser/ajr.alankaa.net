"""
core/deduplication.py
====================
Stable identity for every record + duplicate detection.

Two different keys, on purpose:
  * Record_ID  -- the IDENTITY of a listing/vehicle across time. The SAME real
    listing must get the SAME Record_ID on every run so we can track its price
    history and mark it Active/Inactive. It therefore must NOT include volatile
    fields like price. It is built from stable identifiers (source + listing id
    or url; for official cars: brand+model+variant+year+dealer).
  * Dedup_Key  -- a human-readable natural key used to spot two records that are
    the *same car offered twice*. It's broader and includes price/seller so we
    can flag POSSIBLE_DUPLICATE without merging different real listings.
"""

from __future__ import annotations

import hashlib

from .utils import slugify


def _hash(*parts) -> str:
    raw = "|".join("" if p is None else str(p) for p in parts)
    return hashlib.sha1(raw.encode("utf-8")).hexdigest()[:16]


def marketplace_record_id(source_name, listing_id, listing_url) -> str:
    """Identity of a classified listing over time.

    Prefer the site's own listing id; fall back to the canonical URL. Never
    include price so that a price change keeps the same identity.
    """
    basis = listing_id or listing_url or ""
    return "ML-" + _hash(slugify(source_name), basis)


def official_record_id(dealer_name, brand, model, variant, year) -> str:
    """Identity of an official new-car trim over time."""
    return "OP-" + _hash(
        slugify(dealer_name), slugify(brand), slugify(model),
        slugify(variant), year,
    )


def offer_record_id(dealer_name, brand, model, variant, offer_title, offer_url) -> str:
    """Identity of a promotion over time."""
    basis = offer_url or offer_title or ""
    return "DO-" + _hash(
        slugify(dealer_name), slugify(brand), slugify(model),
        slugify(variant), slugify(basis),
    )


def marketplace_dedup_key(row: dict) -> str:
    """Broad natural key to spot the same car listed twice (different Record_ID)."""
    return "|".join(str(x) for x in [
        slugify(row.get("Source_Name")),
        slugify(row.get("Brand_Normalized")),
        slugify(row.get("Model_Normalized")),
        row.get("Model_Year"),
        row.get("Price_KWD"),
        row.get("Mileage_KM"),
        slugify(row.get("Seller_Name")),
    ])


def official_dedup_key(row: dict) -> str:
    return "|".join(str(x) for x in [
        slugify(row.get("Dealer_Name")),
        slugify(row.get("Brand_Normalized")),
        slugify(row.get("Model_Normalized")),
        slugify(row.get("Variant_Normalized")),
        row.get("Model_Year"),
    ])


def offer_dedup_key(row: dict) -> str:
    return "|".join(str(x) for x in [
        slugify(row.get("Dealer_Name")),
        slugify(row.get("Brand_Normalized")),
        slugify(row.get("Model_Normalized")),
        slugify(row.get("Variant_Normalized")),
        slugify(row.get("Offer_Title")),
    ])


def find_duplicates(rows: list[dict], dedup_key_field="Dedup_Key") -> set[str]:
    """Return the set of Record_IDs that share a Dedup_Key with another record.

    We flag *all* members of a duplicate group so a human can decide; we never
    drop any of them automatically.
    """
    seen = {}
    dupes = set()
    for row in rows:
        key = row.get(dedup_key_field)
        rid = row.get("Record_ID")
        if key is None:
            continue
        if key in seen:
            dupes.add(rid)
            dupes.add(seen[key])
        else:
            seen[key] = rid
    return dupes


def find_inconsistent_prices(rows: list[dict], spread_pct: float = 60.0) -> set[str]:
    """Flag vehicles (same Vehicle_Key + Year + Condition) whose prices vary
    suspiciously widely across listings in the SAME snapshot.

    Returns Record_IDs to flag INCONSISTENT_PRICE. This catches data errors
    (e.g. a 25,000 KWD car mis-scraped as 2,500) without deleting anything.
    """
    groups: dict[tuple, list[dict]] = {}
    for row in rows:
        price = row.get("Price_KWD")
        if price is None or price <= 0:
            continue
        key = (row.get("Vehicle_Key"), row.get("Model_Year"), row.get("Condition"))
        groups.setdefault(key, []).append(row)

    flagged = set()
    for key, group in groups.items():
        if len(group) < 3:
            continue  # need a few points to judge
        prices = sorted(r["Price_KWD"] for r in group)
        median = prices[len(prices) // 2]
        if median <= 0:
            continue
        for r in group:
            deviation = abs(r["Price_KWD"] - median) / median * 100
            if deviation >= spread_pct:
                flagged.add(r.get("Record_ID"))
    return flagged
