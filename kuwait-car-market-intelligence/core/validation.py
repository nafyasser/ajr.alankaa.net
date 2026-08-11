"""
core/validation.py
==================
Data-quality engine. Runs AFTER normalization, BEFORE export.

Philosophy (explicit management requirement):
  * NEVER delete a suspicious record. Flag it.
  * Each row gets a single worst-case `Quality_Flag` + a human `Quality_Issue`
    string, and a `Data_Confidence` (High/Medium/Low).
  * Every individual problem is ALSO emitted as a Data_Quality row so the
    dashboard can list issues field-by-field.

Bounds are configurable via config/sources.yaml -> validation:. Defaults are
Kuwait-market sane (KWD prices, plausible years, plausible mileage).
"""

from __future__ import annotations

from dataclasses import dataclass, field

from .schema import QUALITY_FLAGS

# Severity ranking so we can pick the single "worst" flag for the row.
_SEVERITY_RANK = {
    "OK": 0,
    "POSSIBLE_DUPLICATE": 1,
    "PRICE_JUMP": 2,
    "CHECK_MILEAGE": 2,
    "CHECK_YEAR": 2,
    "PARSE_SUSPECT": 3,
    "CHECK_PRICE": 3,
    "PRICE_OUTLIER": 3,
    "INCONSISTENT_PRICE": 3,
    "MODEL_BRAND_MISMATCH": 4,
    "MISSING_YEAR": 4,
    "MISSING_MODEL": 5,
    "MISSING_BRAND": 5,
}

DEFAULT_BOUNDS = {
    "price_min_kwd": 100,          # below this a car price is implausible
    "price_max_kwd": 200_000,      # above this needs a human look
    "year_min": 1980,
    "year_max": 2027,              # current model year + 1
    "mileage_min_km": 0,
    "mileage_max_km": 1_000_000,
    "price_jump_pct": 40,          # % change vs previous snapshot that trips PRICE_JUMP
}


@dataclass
class QualityResult:
    flag: str = "OK"
    issues: list = field(default_factory=list)   # list[(field, flag, severity, msg, value)]
    confidence: str = "High"

    def add(self, field_name, flag, severity, message, value=None):
        self.issues.append((field_name, flag, severity, message, value))

    def finalize(self):
        """Collapse issues into the single worst flag + a combined message."""
        if not self.issues:
            self.flag = "OK"
            return self
        worst = max(self.issues, key=lambda i: _SEVERITY_RANK.get(i[1], 0))
        self.flag = worst[1]
        msgs = "; ".join(dict.fromkeys(i[3] for i in self.issues))  # dedupe, keep order
        self.combined_message = msgs
        return self


class Validator:
    def __init__(self, bounds: dict | None = None):
        self.b = {**DEFAULT_BOUNDS, **(bounds or {})}

    # -- listing / official price validation --------------------------------

    def validate_vehicle_row(self, row: dict, previous_price: float | None = None) -> QualityResult:
        """Validate a Market_Listings or Official_Prices row (dict).

        `previous_price` is the last snapshot's Price_KWD for the same Record_ID,
        used to detect PRICE_JUMP. Pass None when unknown.
        """
        r = QualityResult()

        brand = row.get("Brand_Normalized")
        model = row.get("Model_Normalized")
        year = row.get("Model_Year")
        price = row.get("Price_KWD")
        price_text = row.get("Price_Text")
        mileage = row.get("Mileage_KM")

        if not brand:
            r.add("Brand_Normalized", "MISSING_BRAND", "ERROR", "Brand is missing")
        if not model:
            r.add("Model_Normalized", "MISSING_MODEL", "ERROR", "Model is missing")

        # Price
        if price is None:
            if price_text:
                # Non-numeric price like "Call us" -> not an error, just no number.
                r.add("Price_KWD", "CHECK_PRICE", "INFO",
                      f"Price not numeric (text kept: '{price_text}')", price_text)
            # If neither price nor text, leave it: some official trims list no price.
        else:
            if price <= 0:
                r.add("Price_KWD", "CHECK_PRICE", "ERROR", "Price is zero or negative", price)
            elif price < self.b["price_min_kwd"]:
                r.add("Price_KWD", "PRICE_OUTLIER", "WARN",
                      f"Price {price} below plausible min {self.b['price_min_kwd']}", price)
            elif price > self.b["price_max_kwd"]:
                r.add("Price_KWD", "PRICE_OUTLIER", "WARN",
                      f"Price {price} above plausible max {self.b['price_max_kwd']}", price)

            if previous_price is not None and previous_price > 0:
                change = abs(price - previous_price) / previous_price * 100
                if change >= self.b["price_jump_pct"]:
                    r.add("Price_KWD", "PRICE_JUMP", "WARN",
                          f"Price changed {change:.0f}% vs previous snapshot "
                          f"({previous_price} -> {price})", price)

        # Year
        if year is not None:
            if not (self.b["year_min"] <= year <= self.b["year_max"]):
                r.add("Model_Year", "CHECK_YEAR", "WARN",
                      f"Year {year} outside [{self.b['year_min']},{self.b['year_max']}]", year)

        # Mileage (used cars)
        if mileage is not None:
            if mileage < self.b["mileage_min_km"] or mileage > self.b["mileage_max_km"]:
                r.add("Mileage_KM", "CHECK_MILEAGE", "WARN",
                      f"Mileage {mileage} implausible", mileage)
            if row.get("Condition") == "New" and mileage and mileage > 1000:
                r.add("Mileage_KM", "CHECK_MILEAGE", "WARN",
                      f"'New' car with {mileage} km", mileage)

        self._apply_confidence(r, row)
        return r.finalize()

    def validate_offer_row(self, row: dict) -> QualityResult:
        r = QualityResult()
        if not row.get("Brand_Normalized"):
            r.add("Brand_Normalized", "MISSING_BRAND", "ERROR", "Brand is missing")
        normal = row.get("Normal_Price_KWD")
        offer = row.get("Offer_Price_KWD")
        if normal is not None and offer is not None:
            if offer > normal:
                r.add("Offer_Price_KWD", "CHECK_PRICE", "WARN",
                      f"Offer price {offer} higher than normal price {normal}", offer)
            disc = row.get("Discount_Percentage")
            if disc is not None and disc > 90:
                r.add("Discount_Percentage", "CHECK_PRICE", "WARN",
                      f"Discount {disc}% looks too large", disc)
        self._apply_confidence(r, row)
        return r.finalize()

    # -- confidence ----------------------------------------------------------

    def _apply_confidence(self, r: QualityResult, row: dict):
        """Confidence policy:
        * Official Dealer numeric price with brand+model -> High
        * Clear marketplace listing with brand+model+price -> High
        * Missing some fields -> Medium
        * Any inferred-from-description field, or hard errors -> Low
        """
        source_type = row.get("Source_Type") or ""
        has_core = bool(row.get("Brand_Normalized") and row.get("Model_Normalized"))
        has_price = row.get("Price_KWD") is not None

        errors = any(i[2] == "ERROR" for i in r.issues)
        inferred = bool(row.get("_inferred_fields"))

        if errors or inferred:
            r.confidence = "Low"
        elif "Official Dealer" in source_type and has_core:
            r.confidence = "High"
        elif has_core and has_price:
            r.confidence = "High"
        elif has_core:
            r.confidence = "Medium"
        else:
            r.confidence = "Low"


def brand_model_consistency(row: dict, models_by_brand: dict) -> tuple[str, str] | None:
    """Return a (flag, message) if the model is not a known model of the brand.

    Only flags when we HAVE a mapping for the brand and the model isn't in it --
    so unknown brands don't produce false positives.
    """
    brand = row.get("Brand_Normalized")
    model = row.get("Model_Normalized")
    if not brand or not model:
        return None
    known = models_by_brand.get(brand)
    if not known:
        return None  # we don't know this brand's catalogue -> can't judge
    from .utils import slugify
    known_slugs = {slugify(k) for k in known.keys()}
    for k, aliases in known.items():
        for a in (aliases or []):
            known_slugs.add(slugify(a))
    if slugify(model) not in known_slugs:
        return ("MODEL_BRAND_MISMATCH",
                f"Model '{model}' is not a known {brand} model")
    return None
