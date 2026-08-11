"""
core/logger.py
=============
Two things named "log" in this project -- keep them distinct:
  1. Python logging (console + logs/run.log) for developers.
  2. The Scraping_Log SHEET rows for management (one row per source per run).

`RunLogger` collects Scraping_Log rows and Data_Quality rows during a run and
hands them to the exporter at the end.
"""

from __future__ import annotations

import logging
import os
from dataclasses import dataclass, field

from .utils import now_kuwait

_LOG_DIR = os.path.join(os.path.dirname(os.path.dirname(__file__)), "logs")


def get_logger(name: str = "kcmi") -> logging.Logger:
    os.makedirs(_LOG_DIR, exist_ok=True)
    logger = logging.getLogger(name)
    if logger.handlers:
        return logger
    logger.setLevel(logging.INFO)
    fmt = logging.Formatter("%(asctime)s | %(levelname)-7s | %(name)s | %(message)s")

    ch = logging.StreamHandler()
    ch.setFormatter(fmt)
    logger.addHandler(ch)

    fh = logging.FileHandler(os.path.join(_LOG_DIR, "run.log"), encoding="utf-8")
    fh.setFormatter(fmt)
    logger.addHandler(fh)
    return logger


@dataclass
class SourceRunStats:
    """Accumulates one Scraping_Log row for a single source in a single run."""
    run_id: str
    source_name: str
    source_type: str
    snapshot_date: str
    start_time: str
    pages_checked: int = 0
    records_found: int = 0
    records_added: int = 0
    records_updated: int = 0
    records_marked_inactive: int = 0
    errors: int = 0
    source_status: str = "OK"          # -> schema.SOURCE_STATUSES
    messages: list = field(default_factory=list)

    def note(self, msg: str):
        self.messages.append(msg)

    def to_row(self) -> dict:
        end = now_kuwait()
        start_dt = _parse_iso(self.start_time)
        duration = int((end - start_dt).total_seconds()) if start_dt else None
        status = "SUCCESS"
        if self.source_status in ("FAILED", "BLOCKED"):
            status = "FAILED"
        elif self.source_status in ("PARTIAL", "NO_DATA") or self.errors:
            status = "PARTIAL"
        return {
            "Run_ID": self.run_id,
            "Source_Name": self.source_name,
            "Source_Type": self.source_type,
            "Snapshot_Date": self.snapshot_date,
            "Start_Time": self.start_time,
            "End_Time": end.strftime("%Y-%m-%d %H:%M:%S"),
            "Duration_Seconds": duration,
            "Pages_Checked": self.pages_checked,
            "Records_Found": self.records_found,
            "Records_Added": self.records_added,
            "Records_Updated": self.records_updated,
            "Records_Marked_Inactive": self.records_marked_inactive,
            "Errors": self.errors,
            "Source_Status": self.source_status,
            "Status": status,
            "Message": " | ".join(self.messages) if self.messages else None,
        }


class RunLogger:
    """Collects Scraping_Log + Data_Quality rows for the whole run."""

    def __init__(self, run_id: str, snapshot_date: str):
        self.run_id = run_id
        self.snapshot_date = snapshot_date
        self.log = get_logger()
        self.scraping_rows: list[dict] = []
        self.quality_rows: list[dict] = []
        self._issue_seq = 0

    def add_source_stats(self, stats: SourceRunStats):
        self.scraping_rows.append(stats.to_row())

    def add_quality_issue(self, *, sheet, record_id, dedup_key, brand, model,
                          field, flag, message, severity, value, source_name, url):
        self._issue_seq += 1
        self.quality_rows.append({
            "Issue_ID": f"{self.run_id}-Q{self._issue_seq:05d}",
            "Run_ID": self.run_id,
            "Snapshot_Date": self.snapshot_date,
            "Sheet": sheet,
            "Record_ID": record_id,
            "Dedup_Key": dedup_key,
            "Brand_Normalized": brand,
            "Model_Normalized": model,
            "Field": field,
            "Quality_Flag": flag,
            "Quality_Issue": message,
            "Severity": severity,
            "Observed_Value": value,
            "Source_Name": source_name,
            "Listing_URL": url,
        })


def _parse_iso(s: str):
    from datetime import datetime
    try:
        return now_kuwait().replace(
            hour=int(s[11:13]), minute=int(s[14:16]), second=int(s[17:19]),
            microsecond=0,
        )
    except Exception:
        return None
