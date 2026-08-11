"""
core/schema.py
==============
THE single source of truth for the output data model.

Every column name that reaches Excel / Power BI is defined here and NOWHERE
else. Scrapers, normalization, validation and the exporter all import these
lists so the schema is guaranteed stable: column names never drift between
runs, which is a hard requirement for Power BI (relationships and measures
break when column names change).

Design notes for the Power BI dashboard this feeds:
  * Star schema.
      - FACT tables:  Market_Listings, Official_Prices, Dealer_Offers
      - DIMENSIONS:   Vehicle_Master (vehicle catalogue), Sources
      - AUDIT:        Scraping_Log, Data_Quality
  * Every fact row carries a `Vehicle_Key` -> join to Vehicle_Master.
  * Every fact row carries a `Source_Name` -> join to Sources.
  * Every fact row carries a `Snapshot_Date` so price history / trends work
    (we NEVER overwrite an old snapshot; each run appends a new one).
  * Raw values are always preserved alongside the normalized value
    (`*_Raw` + `*_Normalized`) so nothing is lost and Power BI can audit.
  * A missing value is ALWAYS None (-> empty cell), never a guessed number
    and never the string "null". Numeric-looking text that is not a real
    number (e.g. "Call us") is preserved in a paired `*_Text` column.

Column order in each list is the column order in the Excel sheet.
"""

from __future__ import annotations

# ---------------------------------------------------------------------------
# Controlled vocabularies (used by normalization + validation)
# ---------------------------------------------------------------------------

SOURCE_TYPES = [
    "Marketplace - Private Seller",
    "Marketplace - Dealer",
    "Marketplace - Showroom",
    "Official Dealer",
    "Official Dealer Promotion",
]

CONDITIONS = ["New", "Used", "Certified Pre-Owned"]

SELLER_TYPES = ["Private User", "Dealer", "Showroom", "Unknown"]

PRICE_TYPES = ["Exact Price", "Starting Price", "Offer Price", "Unknown"]

STATUSES = ["Active", "Inactive"]

CONFIDENCE_LEVELS = ["High", "Medium", "Low"]

# Quality flags are a controlled set so Power BI can slice on them reliably.
QUALITY_FLAGS = [
    "OK",
    "CHECK_PRICE",
    "MISSING_BRAND",
    "MISSING_MODEL",
    "MISSING_YEAR",
    "CHECK_YEAR",
    "CHECK_MILEAGE",
    "POSSIBLE_DUPLICATE",
    "MODEL_BRAND_MISMATCH",
    "PRICE_OUTLIER",
    "PRICE_JUMP",           # large price change vs previous snapshot
    "INCONSISTENT_PRICE",   # same vehicle, wildly different prices
    "PARSE_SUSPECT",        # page parsed but values look wrong -> review source
]

SOURCE_STATUSES = ["OK", "PARTIAL", "FAILED", "BLOCKED", "NO_DATA"]

# ---------------------------------------------------------------------------
# Shared audit/lineage columns present on EVERY fact row.
# Keeping these identical across the three fact tables lets Power BI append
# them into a single "AllRecords" query if desired.
# ---------------------------------------------------------------------------

_LINEAGE = [
    "Record_ID",          # stable surrogate key for this row (see deduplication.py)
    "Dedup_Key",          # human-readable natural key used to detect duplicates
    "Snapshot_Date",      # YYYY-MM-DD  -> the day this snapshot was taken
    "Run_ID",             # links to Scraping_Log
    "Scrape_Date",        # YYYY-MM-DD
    "Scrape_Time",        # HH:MM:SS (24h, Asia/Kuwait)
    "First_Seen_Date",    # first snapshot this record ever appeared in
    "Last_Seen_Date",     # most recent snapshot this record appeared in
    "Status",             # Active | Inactive
    "Source_Name",        # -> Sources.Source_Name
    "Source_Type",        # controlled: SOURCE_TYPES
    "Source_URL",         # base website
    "Vehicle_Key",        # -> Vehicle_Master.Vehicle_Key
    "Data_Confidence",    # High | Medium | Low
    "Quality_Flag",       # controlled: QUALITY_FLAGS (worst flag on the row)
    "Quality_Issue",      # free text describing the flag(s)
]

_VEHICLE_IDENTITY = [
    "Brand_Raw", "Brand_Normalized",
    "Model_Raw", "Model_Normalized",
    "Variant_Raw", "Variant_Normalized",
    "Model_Year",
]

# ---------------------------------------------------------------------------
# 1) MARKET_LISTINGS  (fact) -- OpenSooq / Hatla2ee / 4Sale style classifieds
# ---------------------------------------------------------------------------

MARKET_LISTINGS_COLUMNS = [
    *_LINEAGE[:2],                      # Record_ID, Dedup_Key
    "Listing_ID",
    "Listing_URL",
    *_VEHICLE_IDENTITY,
    "Condition",                        # New | Used | Certified Pre-Owned
    # --- price ---
    "Price_KWD",                        # numeric or None
    "Price_Text",                       # original text if not clean-numeric
    "Price_Type",                       # Exact / Starting / Offer / Unknown
    # --- specs ---
    "Mileage_KM",                       # numeric or None
    "Transmission_Raw", "Transmission_Normalized",
    "Fuel_Type_Raw", "Fuel_Type_Normalized",
    "Engine_Size_L",                    # numeric litres or None
    "Body_Type_Raw", "Body_Type_Normalized",
    "Exterior_Color_Raw", "Exterior_Color_Normalized",
    "Interior_Color_Raw", "Interior_Color_Normalized",
    "Specs_Region",                     # GCC | American | European | Other | None
    "Warranty",
    # --- seller ---
    "Seller_Name",
    "Seller_Type",                      # Private User | Dealer | Showroom | Unknown
    # --- location ---
    "Location",
    "Governorate",
    "Area",
    # --- financing ---
    "Financing_Available",              # True/False/None
    "Down_Payment_KWD",
    "Monthly_Installment_KWD",
    # --- meta ---
    "Listing_Date",
    "Description",
    # --- lineage (rest) ---
    "Snapshot_Date", "Run_ID", "Scrape_Date", "Scrape_Time",
    "First_Seen_Date", "Last_Seen_Date", "Status",
    "Source_Name", "Source_Type", "Source_URL", "Vehicle_Key",
    "Data_Confidence", "Quality_Flag", "Quality_Issue",
]

# ---------------------------------------------------------------------------
# 2) OFFICIAL_PRICES  (fact) -- manufacturer / official dealer new-car pages
# ---------------------------------------------------------------------------

OFFICIAL_PRICES_COLUMNS = [
    *_LINEAGE[:2],
    "Vehicle_URL",
    *_VEHICLE_IDENTITY,
    # --- price ---
    "Price_KWD",
    "Price_Text",
    "Price_Type",                       # usually Starting Price or Exact Price
    "Starting_Price_KWD",
    "Exact_Price_KWD",
    # --- powertrain / specs ---
    "Engine",
    "Horsepower_HP",
    "Torque_NM",
    "Transmission_Raw", "Transmission_Normalized",
    "Drive_Type",                       # FWD/RWD/AWD/4WD
    "Fuel_Type_Raw", "Fuel_Type_Normalized",
    "Seats",
    "Body_Type_Raw", "Body_Type_Normalized",
    "Exterior_Options",
    "Interior_Options",
    # --- features ---
    "Main_Features",
    "Safety_Features",
    "Technology_Features",
    # --- ownership ---
    "Warranty",
    "Service_Package",
    # --- dealer ---
    "Dealer_Name",
    "Dealer_Website",
    # --- lineage (rest) ---
    "Snapshot_Date", "Run_ID", "Scrape_Date", "Scrape_Time",
    "First_Seen_Date", "Last_Seen_Date", "Status",
    "Source_Name", "Source_Type", "Source_URL", "Vehicle_Key",
    "Data_Confidence", "Quality_Flag", "Quality_Issue",
]

# ---------------------------------------------------------------------------
# 3) DEALER_OFFERS  (fact) -- promotions / campaigns
# ---------------------------------------------------------------------------

DEALER_OFFERS_COLUMNS = [
    *_LINEAGE[:2],
    "Offer_ID",
    "Offer_URL",
    *_VEHICLE_IDENTITY,
    # --- pricing ---
    "Normal_Price_KWD",
    "Offer_Price_KWD",
    "Discount_Amount_KWD",
    "Discount_Percentage",
    # --- offer content ---
    "Offer_Title",
    "Offer_Type",                       # Ramadan / Summer / YearEnd / Finance / Cashback / ...
    "Offer_Description",
    "Free_Items",                       # "Free Insurance; Free Registration"
    "Benefits",                         # cashback / trade-in bonus / warranty extension ...
    # --- finance ---
    "Finance_Available",
    "Finance_Details",
    "Down_Payment_KWD",
    "Monthly_Installment_KWD",
    "Number_Of_Months",
    # --- validity ---
    "Offer_Start_Date",
    "Offer_End_Date",
    "Terms_Conditions",
    "Date_Collected",
    # --- dealer ---
    "Dealer_Name",
    "Dealer_Website",
    # --- lineage (rest) ---
    "Snapshot_Date", "Run_ID", "Scrape_Date", "Scrape_Time",
    "First_Seen_Date", "Last_Seen_Date", "Status",
    "Source_Name", "Source_Type", "Source_URL", "Vehicle_Key",
    "Data_Confidence", "Quality_Flag", "Quality_Issue",
]

# ---------------------------------------------------------------------------
# 4) VEHICLE_MASTER  (dimension)
# ---------------------------------------------------------------------------

VEHICLE_MASTER_COLUMNS = [
    "Vehicle_Key",        # PK: brand|model|variant slug (normalized)
    "Brand",
    "Model",
    "Variant",
    "Body_Type",
    "Segment",            # A/B/C/D-segment, SUV-Compact, Pickup, ...
    "Country_Of_Origin",
    "First_Seen_Date",
    "Last_Seen_Date",
    "Seen_In_Sources",    # count of distinct sources that referenced this vehicle
]

# ---------------------------------------------------------------------------
# 5) SOURCES  (dimension)
# ---------------------------------------------------------------------------

SOURCES_COLUMNS = [
    "Source_ID",
    "Source_Name",
    "Source_Type",
    "Source_Category",    # Marketplace | Official
    "Source_Website",
    "Country",
    "Robots_Allowed",     # True/False/Unknown
    "Enabled",
    "Last_Scraped_Date",
    "Last_Scrape_Status", # -> SOURCE_STATUSES
    "Notes",
]

# ---------------------------------------------------------------------------
# 6) SCRAPING_LOG  (audit)
# ---------------------------------------------------------------------------

SCRAPING_LOG_COLUMNS = [
    "Run_ID",
    "Source_Name",
    "Source_Type",
    "Snapshot_Date",
    "Start_Time",
    "End_Time",
    "Duration_Seconds",
    "Pages_Checked",
    "Records_Found",
    "Records_Added",
    "Records_Updated",
    "Records_Marked_Inactive",
    "Errors",
    "Source_Status",      # -> SOURCE_STATUSES  (FAILED => data NOT trusted)
    "Status",             # SUCCESS | PARTIAL | FAILED
    "Message",
]

# ---------------------------------------------------------------------------
# 7) DATA_QUALITY  (audit)
# ---------------------------------------------------------------------------

DATA_QUALITY_COLUMNS = [
    "Issue_ID",
    "Run_ID",
    "Snapshot_Date",
    "Sheet",              # which fact table
    "Record_ID",
    "Dedup_Key",
    "Brand_Normalized",
    "Model_Normalized",
    "Field",              # column that triggered the issue
    "Quality_Flag",       # -> QUALITY_FLAGS
    "Quality_Issue",
    "Severity",           # INFO | WARN | ERROR
    "Observed_Value",
    "Source_Name",
    "Listing_URL",
]

# ---------------------------------------------------------------------------
# Registry: sheet name -> column list.  The exporter iterates this so adding a
# sheet is a one-line change and impossible to get out of sync.
# ---------------------------------------------------------------------------

SHEETS = {
    "Market_Listings": MARKET_LISTINGS_COLUMNS,
    "Official_Prices": OFFICIAL_PRICES_COLUMNS,
    "Dealer_Offers": DEALER_OFFERS_COLUMNS,
    "Vehicle_Master": VEHICLE_MASTER_COLUMNS,
    "Sources": SOURCES_COLUMNS,
    "Scraping_Log": SCRAPING_LOG_COLUMNS,
    "Data_Quality": DATA_QUALITY_COLUMNS,
}

# Columns that Power BI should treat as numeric (exporter writes them as
# numbers, never text, and leaves blanks for None).
NUMERIC_COLUMNS = {
    "Price_KWD", "Starting_Price_KWD", "Exact_Price_KWD", "Normal_Price_KWD",
    "Offer_Price_KWD", "Discount_Amount_KWD", "Discount_Percentage",
    "Down_Payment_KWD", "Monthly_Installment_KWD", "Number_Of_Months",
    "Mileage_KM", "Engine_Size_L", "Model_Year", "Horsepower_HP",
    "Torque_NM", "Seats", "Pages_Checked", "Records_Found", "Records_Added",
    "Records_Updated", "Records_Marked_Inactive", "Errors", "Duration_Seconds",
    "Seen_In_Sources",
}

DATE_COLUMNS = {
    "Snapshot_Date", "Scrape_Date", "First_Seen_Date", "Last_Seen_Date",
    "Listing_Date", "Offer_Start_Date", "Offer_End_Date", "Date_Collected",
    "Last_Scraped_Date",
}


def empty_row(sheet_name: str) -> dict:
    """Return a dict with every column for `sheet_name` set to None.

    Scrapers build rows by starting from this and filling what they find, which
    guarantees they can never accidentally add or misname a column.
    """
    return {col: None for col in SHEETS[sheet_name]}
