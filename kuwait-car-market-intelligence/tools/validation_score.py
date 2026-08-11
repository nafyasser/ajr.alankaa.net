"""
tools/validation_score.py
========================
Reads the filled-in output/validation_sample.csv and computes the accuracy %:
overall, per sheet, and per field. THIS is the number to report to management
before trusting a source ("MG Kuwait official prices: 100% on 10 vehicles /
7 fields; OpenSooq: 96% on 20 listings / 8 fields").

Scoring: each row with Correct_(Y/N) filled counts once. Y = correct.
Blank rows are treated as "not yet reviewed" and excluded from the denominator
(and reported separately) so a half-finished review doesn't inflate the score.

Usage:
    python tools/validation_score.py                     # reads output/validation_sample.csv
    python tools/validation_score.py path/to/file.csv
"""

from __future__ import annotations

import csv
import os
import sys
from collections import defaultdict

DEFAULT = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))),
                       "output", "validation_sample.csv")


def score(path=DEFAULT):
    if not os.path.exists(path):
        print(f"Not found: {path}\nRun tools/validation_sample.py first.")
        return 1
    total = correct = blank = 0
    by_sheet = defaultdict(lambda: [0, 0])   # [correct, total]
    by_field = defaultdict(lambda: [0, 0])

    with open(path, "r", encoding="utf-8-sig") as fh:
        for row in csv.DictReader(fh):
            verdict = (row.get("Correct_(Y/N)") or "").strip().upper()
            if verdict not in ("Y", "N"):
                blank += 1
                continue
            total += 1
            is_ok = verdict == "Y"
            correct += int(is_ok)
            by_sheet[row["Sheet"]][0] += int(is_ok)
            by_sheet[row["Sheet"]][1] += 1
            by_field[row["Field"]][0] += int(is_ok)
            by_field[row["Field"]][1] += 1

    def pct(c, t):
        return f"{(c / t * 100):.1f}%" if t else "n/a"

    line = "=" * 56
    print(f"\n{line}\nVALIDATION ACCURACY REPORT\n{line}")
    print(f"Overall: {pct(correct, total)}  ({correct}/{total} checks)   "
          f"[{blank} not yet reviewed]")
    print("\nBy sheet:")
    for sheet, (c, t) in sorted(by_sheet.items()):
        print(f"  {sheet:<18}: {pct(c, t):>7}  ({c}/{t})")
    print("\nBy field:")
    for field, (c, t) in sorted(by_field.items(), key=lambda x: x[1][0] / x[1][1] if x[1][1] else 1):
        print(f"  {field:<22}: {pct(c, t):>7}  ({c}/{t})")
    print(line)
    print("Guideline: promote a source to production at >= 98% overall AND no "
          "field < 90%. Otherwise recalibrate selectors/mappings and re-sample.\n")
    return 0


if __name__ == "__main__":
    sys.exit(score(sys.argv[1] if len(sys.argv) > 1 else DEFAULT))
