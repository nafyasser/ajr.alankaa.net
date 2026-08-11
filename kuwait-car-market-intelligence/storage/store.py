"""
storage/store.py
===============
Append-only historical store. THIS is the dataset; Excel is just a view of it.

Why not overwrite each run?
  Management explicitly needs price history, listing counts over time, offer
  changes. So every run appends a NEW snapshot keyed by (Record_ID,
  Snapshot_Date). We NEVER edit a past snapshot's price.

Storage format: one JSONL file per fact table under data/.
  data/market_listings.jsonl
  data/official_prices.jsonl
  data/dealer_offers.jsonl
Each line is one record (one Record_ID at one Snapshot_Date).

The store also tracks lifecycle across snapshots:
  * First_Seen_Date  = earliest snapshot a Record_ID appeared in.
  * Last_Seen_Date   = latest snapshot it appeared in.
  * Status           = "Active" if seen in the current run, else "Inactive"
    (we carry a fresh Inactive snapshot forward so the dashboard shows it
    disappeared, but keep all its historical Active snapshots intact).

JSONL is chosen for zero-dependency durability and easy diffing. For very large
datasets swap this class for a Parquet/DB backend -- the interface stays the same.
"""

from __future__ import annotations

import json
import os
from collections import defaultdict

_DATA_DIR = os.path.join(os.path.dirname(os.path.dirname(__file__)), "data")

_FILES = {
    "Market_Listings": "market_listings.jsonl",
    "Official_Prices": "official_prices.jsonl",
    "Dealer_Offers": "dealer_offers.jsonl",
}


class HistoryStore:
    def __init__(self, data_dir: str | None = None):
        self.data_dir = data_dir or _DATA_DIR
        os.makedirs(self.data_dir, exist_ok=True)

    def _path(self, sheet: str) -> str:
        return os.path.join(self.data_dir, _FILES[sheet])

    # -- read ----------------------------------------------------------------

    def load_all(self, sheet: str) -> list[dict]:
        path = self._path(sheet)
        if not os.path.exists(path):
            return []
        rows = []
        with open(path, "r", encoding="utf-8") as fh:
            for line in fh:
                line = line.strip()
                if line:
                    rows.append(json.loads(line))
        return rows

    def latest_by_record(self, sheet: str) -> dict[str, dict]:
        """Most recent snapshot per Record_ID (by Snapshot_Date)."""
        latest: dict[str, dict] = {}
        for row in self.load_all(sheet):
            rid = row.get("Record_ID")
            if rid is None:
                continue
            cur = latest.get(rid)
            if cur is None or (row.get("Snapshot_Date") or "") >= (cur.get("Snapshot_Date") or ""):
                latest[rid] = row
        return latest

    def first_seen_map(self, sheet: str) -> dict[str, str]:
        """Earliest Snapshot_Date per Record_ID."""
        first: dict[str, str] = {}
        for row in self.load_all(sheet):
            rid = row.get("Record_ID")
            sd = row.get("Snapshot_Date")
            if rid is None or sd is None:
                continue
            if rid not in first or sd < first[rid]:
                first[rid] = sd
        return first

    def previous_price(self, sheet: str, record_id: str, before_date: str) -> float | None:
        """The Price_KWD from the most recent snapshot strictly before `before_date`."""
        best_date, best_price = None, None
        for row in self.load_all(sheet):
            if row.get("Record_ID") != record_id:
                continue
            sd = row.get("Snapshot_Date")
            if sd is None or sd >= before_date:
                continue
            price = row.get("Price_KWD")
            if price is None:
                continue
            if best_date is None or sd > best_date:
                best_date, best_price = sd, price
        return best_price

    # -- write ---------------------------------------------------------------

    def append_snapshot(self, sheet: str, rows: list[dict]):
        """Persist the current run's rows for one Snapshot_Date.

        Idempotent per day: if a row with the same (Record_ID, Snapshot_Date)
        already exists (e.g. the job is re-run the same day), the OLD same-day
        row is replaced rather than duplicated. Snapshots from OTHER days are
        never touched -- history is preserved.
        """
        if not rows:
            return
        path = self._path(sheet)
        incoming_keys = {(r.get("Record_ID"), r.get("Snapshot_Date")) for r in rows}
        existing = self.load_all(sheet)
        kept = [r for r in existing
                if (r.get("Record_ID"), r.get("Snapshot_Date")) not in incoming_keys]
        with open(path, "w", encoding="utf-8") as fh:
            for row in kept + rows:
                fh.write(json.dumps(row, ensure_ascii=False, default=str) + "\n")

    def build_inactive_carryforward(self, sheet: str, active_ids: set[str],
                                    snapshot_date: str, run_id: str) -> list[dict]:
        """For records that existed before but are NOT in this run, produce one
        fresh snapshot row marked Inactive so the dashboard reflects disappearance.

        We clone the record's most recent snapshot, flip Status, and stamp the
        new Snapshot_Date. Their historical Active rows remain untouched.
        """
        carry = []
        latest = self.latest_by_record(sheet)
        for rid, row in latest.items():
            if rid in active_ids:
                continue
            if row.get("Status") == "Inactive" and row.get("Snapshot_Date") == snapshot_date:
                continue
            clone = dict(row)
            clone["Status"] = "Inactive"
            clone["Snapshot_Date"] = snapshot_date
            clone["Run_ID"] = run_id
            # Last_Seen_Date stays at its previous value (last time it was Active).
            carry.append(clone)
        return carry
