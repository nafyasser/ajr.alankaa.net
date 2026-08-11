"""
core/utils.py
=============
Low-level parsing primitives shared by every scraper.

Golden rule implemented here: NEVER invent data.
  * If a value cannot be parsed into a real number, we return None and keep the
    original text so a human can see exactly what the source said.
  * We never round, guess, or "fix" a value silently.

These functions are pure and fully unit-tested (see tests/test_core.py), because
they are where most real-world data bugs hide (Arabic digits, thousands
separators, "starting from", "Call us", etc.).
"""

from __future__ import annotations

import re
import unicodedata
from datetime import datetime
from zoneinfo import ZoneInfo

KUWAIT_TZ = ZoneInfo("Asia/Kuwait")

# Arabic-Indic and Eastern Arabic-Indic digits -> ASCII
_ARABIC_DIGITS = str.maketrans("٠١٢٣٤٥٦٧٨٩۰۱۲۳۴۵۶۷۸۹", "01234567890123456789")

# Tokens that mean "no price / contact for price" -> Price must be NULL.
_NON_PRICE_TOKENS = (
    "call", "contact", "negotiable", "قابل للتفاوض", "اتصل", "بالاتصال",
    "on request", "ask", "poa", "price on request", "السعر عند",
)

# Tokens that indicate a "starting from" price (numeric kept, type flagged).
_STARTING_TOKENS = (
    "starting", "starts", "from", "يبدأ", "ابتداء", "تبدأ من", "بدءا",
)


def now_kuwait() -> datetime:
    """Current time in Asia/Kuwait (all timestamps are Kuwait-local)."""
    return datetime.now(KUWAIT_TZ)


def normalize_digits(text: str) -> str:
    """Convert Arabic-Indic digits to ASCII digits. Leaves everything else."""
    if text is None:
        return ""
    return str(text).translate(_ARABIC_DIGITS)


def clean_text(text) -> str | None:
    """Collapse whitespace, strip, normalize unicode. Return None if empty."""
    if text is None:
        return None
    text = unicodedata.normalize("NFKC", str(text))
    text = re.sub(r"\s+", " ", text).strip()
    return text or None


def parse_price(raw) -> tuple[float | None, str | None, str]:
    """Parse a price string into (value, original_text, price_type).

    Returns
    -------
    value : float | None
        The numeric KWD value, or None if it is not a real number.
    original_text : str | None
        The original text, preserved ONLY when we could not produce a clean
        number (so Power BI can show "Call us" etc. without corrupting Price_KWD).
    price_type : str
        One of PRICE_TYPES: "Exact Price", "Starting Price", or "Unknown".

    Rules
    -----
      "5,999 KD"            -> (5999.0, None, "Exact Price")
      "Starting from 5,999" -> (5999.0, None, "Starting Price")
      "Call us"            -> (None, "Call us", "Unknown")
      "" / None            -> (None, None, "Unknown")
      "٥٬٩٩٩"              -> (5999.0, None, "Exact Price")
    """
    if raw is None:
        return None, None, "Unknown"

    original = clean_text(raw)
    if not original:
        return None, None, "Unknown"

    text = normalize_digits(original).lower()

    # Explicit "no price" tokens -> keep text, no number.
    if any(tok in text for tok in _NON_PRICE_TOKENS):
        # But only if there is also no usable number; some ads say
        # "5999 or call us". If a clean number exists we still capture it.
        num = _first_number(text)
        if num is None:
            return None, original, "Unknown"

    price_type = "Starting Price" if any(t in text for t in _STARTING_TOKENS) else "Exact Price"

    num = _first_number(text)
    if num is None:
        return None, original, "Unknown"
    return num, None, price_type


def _strip_thousands(text: str) -> str:
    """Remove thousands separators (ASCII ',' and Arabic '٬' U+066C) and
    convert the Arabic decimal separator '٫' (U+066B) to '.'.

    Domain convention (Kuwait / US style): comma = thousands, dot = decimal.
    Kuwait car prices are overwhelmingly written this way ("5,999 KD",
    "45,000 km"), so this is unambiguous for our sources.
    """
    return text.replace("٬", "").replace(",", "").replace("٫", ".")


def _first_number(text: str) -> float | None:
    """Extract the first plausible number as a float. None if none present."""
    t = _strip_thousands(text)
    m = re.search(r"\d+(?:\.\d+)?", t)
    if not m:
        return None
    try:
        return float(m.group(0))
    except ValueError:
        return None


def parse_int(raw) -> int | None:
    """Parse an integer (mileage, year, seats, HP...). None if not a real int."""
    if raw is None:
        return None
    text = _strip_thousands(normalize_digits(clean_text(raw) or ""))
    m = re.search(r"\d+", text)
    if not m:
        return None
    token = m.group(0)
    try:
        return int(token)
    except ValueError:
        return None


def parse_float(raw) -> float | None:
    """Parse a decimal number (engine size in litres etc.)."""
    if raw is None:
        return None
    text = normalize_digits(clean_text(raw) or "")
    m = re.search(r"\d+(?:[.,]\d+)?", text)
    if not m:
        return None
    try:
        return float(m.group(0).replace(",", "."))
    except ValueError:
        return None


def parse_year(raw) -> int | None:
    """Parse a 4-digit model year. Returns None if not a plausible year token."""
    if raw is None:
        return None
    text = normalize_digits(clean_text(raw) or "")
    m = re.search(r"(19|20)\d{2}", text)
    if not m:
        return None
    return int(m.group(0))


def parse_percentage(raw) -> float | None:
    """Parse a percentage like '15%' or '15 percent' -> 15.0."""
    if raw is None:
        return None
    text = normalize_digits(clean_text(raw) or "")
    m = re.search(r"(\d+(?:\.\d+)?)\s*(%|percent|بالمئة|بالمائة)", text)
    if m:
        return float(m.group(1))
    return None


def parse_bool(raw) -> bool | None:
    """Best-effort boolean from a yes/no-ish token; None when unknown."""
    if raw is None:
        return None
    text = normalize_digits(clean_text(raw) or "").lower()
    if not text:
        return None
    if any(t in text for t in ("yes", "available", "متوفر", "نعم", "true", "متاح")):
        return True
    if any(t in text for t in ("no", "not available", "غير متوفر", "لا", "false")):
        return False
    return None


def slugify(text) -> str:
    """Case/space/dash-insensitive slug used for matching + keys.

    Unicode-aware: Latin 'MG HS' and 'MG-HS' both -> 'mg-hs', while Arabic is
    PRESERVED ('مج' -> 'مج') so Arabic aliases in mappings.yaml actually match.
    (A previous ascii-only version silently dropped all Arabic, which broke
    every Arabic alias -- do not reintroduce that.)
    """
    text = normalize_digits(clean_text(text) or "").lower()
    # Any run of non-word characters (spaces, dashes, punctuation) -> single '-'.
    # \w is unicode-aware for str in Python 3, so Arabic letters are kept.
    text = re.sub(r"[^\w]+", "-", text, flags=re.UNICODE)
    text = re.sub(r"_+", "-", text)
    text = re.sub(r"-+", "-", text).strip("-")
    return text or "unknown"
