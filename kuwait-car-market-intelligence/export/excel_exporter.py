"""
export/excel_exporter.py
=======================
Writes the 7-sheet Excel workbook that Power BI consumes.

Contract with Power BI (do not break):
  * Sheet names + column names come straight from core.schema.SHEETS and never
    change between runs.
  * Numeric columns are written as real numbers (or blank), never text.
  * Date columns are written as ISO strings 'YYYY-MM-DD' (Power BI parses these
    unambiguously; we avoid Excel's locale-dependent date serials).
  * Missing values are blank cells (None), never the string "null".
  * Row 1 is a frozen, bold, filtered header. One table per sheet.

The exporter does NO business logic -- it just renders whatever rows the
pipeline produced, in schema order.
"""

from __future__ import annotations

import os

from openpyxl import Workbook
from openpyxl.styles import Alignment, Font, PatternFill
from openpyxl.utils import get_column_letter

from core.schema import DATE_COLUMNS, NUMERIC_COLUMNS, SHEETS

_HEADER_FILL = PatternFill("solid", fgColor="1F3864")
_HEADER_FONT = Font(bold=True, color="FFFFFF")
_FLAG_FILLS = {
    "OK": None,
    "CHECK_PRICE": "FFF2CC",
    "PRICE_OUTLIER": "FFF2CC",
    "PRICE_JUMP": "FFE699",
    "MISSING_BRAND": "F8CBAD",
    "MISSING_MODEL": "F8CBAD",
    "MODEL_BRAND_MISMATCH": "F8CBAD",
    "POSSIBLE_DUPLICATE": "DDEBF7",
    "INCONSISTENT_PRICE": "FCE4D6",
}


def _coerce(col: str, value):
    """Return an Excel-safe value for the given column."""
    if value is None:
        return None
    if col in NUMERIC_COLUMNS:
        if isinstance(value, bool):
            return value
        try:
            num = float(value)
            return int(num) if num.is_integer() else num
        except (TypeError, ValueError):
            return None  # non-numeric in a numeric column -> blank (never text)
    if col in DATE_COLUMNS:
        return str(value)[:10] if value else None
    if isinstance(value, (list, tuple, set)):
        return "; ".join(str(v) for v in value)
    return value


def export_workbook(sheet_data: dict[str, list[dict]], out_path: str) -> str:
    """Render sheet_data ({sheet_name: [row dicts]}) to an xlsx at out_path."""
    os.makedirs(os.path.dirname(out_path) or ".", exist_ok=True)
    wb = Workbook()
    wb.remove(wb.active)

    for sheet_name, columns in SHEETS.items():
        ws = wb.create_sheet(title=sheet_name)
        rows = sheet_data.get(sheet_name, [])

        # header
        for c_idx, col in enumerate(columns, start=1):
            cell = ws.cell(row=1, column=c_idx, value=col)
            cell.fill = _HEADER_FILL
            cell.font = _HEADER_FONT
            cell.alignment = Alignment(vertical="center")

        # body
        flag_col = columns.index("Quality_Flag") + 1 if "Quality_Flag" in columns else None
        for r_idx, row in enumerate(rows, start=2):
            for c_idx, col in enumerate(columns, start=1):
                ws.cell(row=r_idx, column=c_idx, value=_coerce(col, row.get(col)))
            # subtle row highlight by quality flag
            if flag_col:
                flag = row.get("Quality_Flag")
                fill_hex = _FLAG_FILLS.get(flag)
                if fill_hex:
                    for c_idx in range(1, len(columns) + 1):
                        ws.cell(row=r_idx, column=c_idx).fill = PatternFill("solid", fgColor=fill_hex)

        # cosmetics
        ws.freeze_panes = "A2"
        last_col = get_column_letter(len(columns))
        ws.auto_filter.ref = f"A1:{last_col}{max(len(rows) + 1, 1)}"
        _autosize(ws, columns, rows)

    wb.save(out_path)
    return out_path


def _autosize(ws, columns, rows, cap=48):
    for c_idx, col in enumerate(columns, start=1):
        width = len(col)
        for row in rows[:200]:  # sample for speed
            v = row.get(col)
            if v is not None:
                width = max(width, min(len(str(v)), cap))
        ws.column_dimensions[get_column_letter(c_idx)].width = min(width + 2, cap)
