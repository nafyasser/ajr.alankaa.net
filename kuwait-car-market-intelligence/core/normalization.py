"""
core/normalization.py
=====================
Turns messy source strings ("MG-HS", "HS Trophy", "اوتوماتيك") into a stable
canonical vocabulary, while ALWAYS keeping the raw value.

Everything is driven by config/mappings.yaml so a non-developer can extend the
mappings without touching Python. Matching is deliberately conservative:
  * exact/slug match first,
  * then alias match,
  * then, for models, a "starts-with the known model" match to peel a trim off
    (e.g. "HS Trophy" -> model "HS", variant "Trophy").
If nothing matches we fall back to a title-cased version of the raw value and
flag confidence lower downstream -- we never map to the "closest looking" brand,
because a wrong brand is worse than an unnormalized one.
"""

from __future__ import annotations

import os
from functools import lru_cache

import yaml

from .utils import clean_text, slugify

_CONFIG_DIR = os.path.join(os.path.dirname(os.path.dirname(__file__)), "config")


@lru_cache(maxsize=1)
def load_mappings(path: str | None = None) -> dict:
    path = path or os.path.join(_CONFIG_DIR, "mappings.yaml")
    with open(path, "r", encoding="utf-8") as fh:
        return yaml.safe_load(fh) or {}


class Normalizer:
    """Stateless-ish normalizer built from mappings.yaml.

    Instantiate once per run and reuse. Pass a custom mappings dict in tests.
    """

    def __init__(self, mappings: dict | None = None):
        self.m = mappings if mappings is not None else load_mappings()
        self._brand_alias = self._build_alias_index(self.m.get("brands", {}))
        # models are nested per canonical brand
        self.models_by_brand = self.m.get("models", {})
        self._color = self._build_alias_index(self.m.get("colors", {}))
        self._transmission = self._build_alias_index(self.m.get("transmission", {}))
        self._fuel = self._build_alias_index(self.m.get("fuel_type", {}))
        self._body = self._build_alias_index(self.m.get("body_type", {}))
        self._specs_region = self._build_alias_index(self.m.get("specs_region", {}))
        self.segments = self.m.get("segments", {})          # "brand|model" -> segment
        self.body_by_model = self.m.get("model_body_type", {})

    # ---- generic alias handling -------------------------------------------

    @staticmethod
    def _build_alias_index(mapping: dict) -> dict:
        """mapping is {canonical: [aliases...]}. Return {slug(alias): canonical}."""
        index = {}
        for canonical, aliases in (mapping or {}).items():
            index[slugify(canonical)] = canonical
            for alias in aliases or []:
                index[slugify(alias)] = canonical
        return index

    @staticmethod
    def _lookup(index: dict, raw):
        val = clean_text(raw)
        if not val:
            return None
        return index.get(slugify(val))

    # ---- brand -------------------------------------------------------------

    def brand(self, raw) -> str | None:
        raw_c = clean_text(raw)
        if not raw_c:
            return None
        hit = self._brand_alias.get(slugify(raw_c))
        if hit:
            return hit
        # Fallback: title-case the raw brand (unnormalized but not wrong).
        return raw_c.title()

    # ---- model + variant ---------------------------------------------------

    def model_variant(self, brand_normalized, raw_model, raw_variant=None):
        """Return (model_normalized, variant_normalized).

        Peels a trim out of the model string when needed:
          brand=MG, raw_model="HS Trophy" -> ("HS", "Trophy")
        Preference order: explicit raw_variant wins for the variant slot; if the
        model string still contains a trailing trim we surface it only when no
        explicit variant was supplied.
        """
        raw_model_c = clean_text(raw_model)
        raw_variant_c = clean_text(raw_variant)
        if not raw_model_c:
            return None, (raw_variant_c.title() if raw_variant_c else None)

        known = self.models_by_brand.get(brand_normalized, {}) if brand_normalized else {}
        model_index = self._build_alias_index(known)

        # 1) direct alias hit on the whole model string
        hit = model_index.get(slugify(raw_model_c))
        if hit:
            model = hit
            trim = raw_variant_c
        else:
            # 2) starts-with a known model -> peel trim
            model, trim = self._peel_model(raw_model_c, known)
            if model is None:
                model = raw_model_c.title()
                trim = raw_variant_c
            else:
                trim = raw_variant_c or trim

        # Official trim strings often repeat the model ("HS Comfort", "ZS Std").
        # Strip a leading model token so the variant merges with marketplace trims
        # ("Comfort"), which is what lets Power BI join official vs market price.
        trim = self._strip_model_prefix(trim, model, known)
        variant = self._normalize_variant(trim)
        return model, variant

    def _strip_model_prefix(self, trim, model, known: dict):
        trim_c = clean_text(trim)
        if not trim_c or not model:
            return trim_c
        candidates = [model, *(known.get(model, []) or [])]
        trim_slug = slugify(trim_c)
        for cand in sorted(candidates, key=lambda c: -len(slugify(c))):
            cslug = slugify(cand)
            if trim_slug == cslug:
                return None  # trim is just the model name -> no real trim
            if trim_slug.startswith(cslug + "-"):
                return trim_c[len(cand):].strip(" -") or None
        return trim_c

    def _peel_model(self, raw_model_c, known: dict):
        """Try to match a known model as a prefix; return (model, leftover_trim)."""
        raw_slug = slugify(raw_model_c)
        best = None
        for canonical, aliases in (known or {}).items():
            candidates = [canonical, *(aliases or [])]
            for cand in candidates:
                cslug = slugify(cand)
                if raw_slug == cslug:
                    return canonical, None
                if raw_slug.startswith(cslug + "-"):
                    leftover = raw_model_c[len(cand):].strip(" -")
                    # keep the longest model match (most specific)
                    if best is None or len(cslug) > best[2]:
                        best = (canonical, leftover or None, len(cslug))
        if best:
            return best[0], best[1]
        return None, None

    def _normalize_variant(self, trim):
        trim = clean_text(trim)
        if not trim:
            return None
        aliases = self.m.get("variants", {})
        index = self._build_alias_index(aliases)
        return index.get(slugify(trim)) or trim.title()

    # ---- simple attribute normalizers -------------------------------------

    def color(self, raw):
        return self._lookup(self._color, raw) or (clean_text(raw).title() if clean_text(raw) else None)

    def transmission(self, raw):
        return self._lookup(self._transmission, raw) or (clean_text(raw).title() if clean_text(raw) else None)

    def fuel_type(self, raw):
        return self._lookup(self._fuel, raw) or (clean_text(raw).title() if clean_text(raw) else None)

    def body_type(self, raw):
        return self._lookup(self._body, raw) or (clean_text(raw).title() if clean_text(raw) else None)

    def specs_region(self, raw):
        return self._lookup(self._specs_region, raw)

    # ---- vehicle key + master dimension -----------------------------------

    def vehicle_key(self, brand_normalized, model_normalized, variant_normalized=None):
        # A key needs at least a real brand AND model to be a joinable vehicle.
        # Brand-wide offers (no model) get None so they don't pollute the
        # Vehicle_Master dimension.
        if not brand_normalized or not model_normalized:
            return None
        parts = [slugify(brand_normalized), slugify(model_normalized)]
        if variant_normalized:
            parts.append(slugify(variant_normalized))
        return "|".join(parts)

    def segment_for(self, brand_normalized, model_normalized):
        key = f"{brand_normalized}|{model_normalized}"
        return self.segments.get(key)

    def body_for_model(self, brand_normalized, model_normalized):
        key = f"{brand_normalized}|{model_normalized}"
        return self.body_by_model.get(key)
