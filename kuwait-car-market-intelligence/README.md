# Kuwait Car Market Intelligence 🚗🇰🇼

أداة احترافية لجمع وتوحيد وتدقيق أسعار السيارات في سوق الكويت من مواقع الإعلانات
(Marketplaces) والمواقع الرسمية للوكلاء (Official Dealers)، وتصديرها إلى ملف
**Excel** جاهز للربط مع **Power BI** لبناء Market Intelligence Dashboard للإدارة العليا.

> **المبدأ الأول في المشروع:** ممنوع اختراع أي معلومة. إذا القيمة غير موجودة
> بالمصدر تُحفظ `NULL` — لا رقم مخمّن ولا معلومة غير موثوقة. Accuracy أهم من السرعة.

النسخة الأولى (v1) تغطي مصدرين:
1. **OpenSooq Kuwait** — إعلانات (Marketplace)
2. **MG Kuwait** — الموقع الرسمي (أسعار جديدة + العروض/Promotions)

البنية Modular بحيث تضيف أي موقع جديد لاحقاً بدون تغيير النظام.

---

## 1) لماذا هذا التصميم؟ (Design goals → Power BI)

كل قرار في بنية البيانات مأخوذ لخدمة داشبورد المقارنات النهائي:

| هدف الإدارة | كيف يدعمه التصميم |
|---|---|
| Our Brand vs Competitors | `Vehicle_Master` (Brand/Model/Variant/Segment) كـ dimension مشتركة |
| Official Price vs Market Price | نفس `Vehicle_Key` يربط `Official_Prices` بـ `Market_Listings` |
| New vs Used | حقل `Condition` قياسي |
| Price by Model / Model Year | حقول Normalized ثابتة + `Model_Year` رقمي |
| Price Trends (تغيّر السعر) | **Snapshot_Date** على كل صف — لا نمسح القديم أبداً |
| Dealer Offers / Discounts / Financing | جدول `Dealer_Offers` مخصص |
| Market Supply / Number of Listings | `Status` (Active/Inactive) + `First/Last_Seen_Date` |
| Price Positioning | كل رقم يرجع لمصدره عبر `Sources` + `Source_Type` |
| ثقة الإدارة بالأرقام | `Data_Confidence` + `Quality_Flag` + جدول `Data_Quality` |

**Star schema:**

```
                 ┌─────────────────┐        ┌───────────────┐
   Market_Listings ─┐               │        │               │
   Official_Prices ─┼──►  Vehicle_Key ──►  Vehicle_Master   Sources ◄── Source_Name
   Dealer_Offers   ─┘               │        │  (dimension)  │   (dimension)
        (facts)                     └─────────────────┘        └───────────────┘
   + Scraping_Log (audit)   + Data_Quality (audit)
```

---

## 2) البنية (Architecture)

```
kuwait-car-market-intelligence/
├── main.py                     # المنسّق/CLI:  run | demo | export
├── config/
│   ├── sources.yaml            # إعدادات كل موقع: URLs, selectors, rate-limits, sanity
│   └── mappings.yaml           # توحيد الأسماء (brand/model/variant/color/…)
├── core/
│   ├── schema.py               # ★ المصدر الوحيد لأسماء الأعمدة (Schema ثابت لـ Power BI)
│   ├── utils.py                # parsing آمن (أسعار/أرقام عربية) — "لا تخترع رقم"
│   ├── normalization.py        # Raw → Normalized + Vehicle_Key
│   ├── validation.py           # Data Quality: Quality_Flag / Confidence
│   ├── deduplication.py        # Record_ID ثابت + كشف التكرار
│   └── logger.py               # Scraping_Log + Data_Quality collectors
├── scrapers/
│   ├── base.py                 # عقد موحّد: robots + retry + rate-limit + Fail-Loud
│   ├── opensooq.py             # OpenSooq Kuwait
│   └── mg_kuwait.py            # MG Kuwait (أسعار + عروض)
├── storage/
│   └── store.py                # مخزن تاريخي append-only (JSONL) — هذا هو الـ Dataset
├── export/
│   └── excel_exporter.py       # كتابة 7 Sheets لـ Power BI
├── tools/
│   ├── validation_sample.py    # يسحب عيّنة للتدقيق اليدوي (20 market + 10 official)
│   └── validation_score.py     # يحسب نسبة الصح (Accuracy %)
├── tests/
│   ├── test_core.py            # 25 اختبار offline (parsing/normalization/scrapers)
│   └── fixtures/*.html         # صفحات محفوظة للاختبار والمعايرة
└── sample_output/kuwait_car_market_SAMPLE.xlsx   # مثال ناتج جاهز للفتح
```

**Fail-Loud (قاعدة أساسية):** كل scraper يفحص شكل الصفحة (`sanity` في `sources.yaml`)
قبل الاستخراج. إذا تغيّر شكل الموقع ولم تعد الـ selectors تطابق، يُعلَّم المصدر
`Source_Status = FAILED` ويُرفَض إخراج صفوفه — نُفضّل نتيجة فارغة صادقة على أعمدة خاطئة صامتة.

---

## 3) الـ Stack التقني (والتوصية)

| الطبقة | الأداة | لماذا |
|---|---|---|
| مواقع static | `requests` + `BeautifulSoup` + `lxml` | سريع وبسيط |
| مواقع dynamic (JS) | `Playwright` (Chromium) | OpenSooq و MG يعتمدان JS |
| Retry/Backoff | `tenacity` | محاولات مهذبة مع انتظار متزايد |
| Config | `PyYAML` | selectors ومعايرة بدون تعديل كود |
| Excel | `openpyxl` | تحكم كامل بالأعمدة/التنسيق لـ Power BI |
| robots.txt | `urllib.robotparser` (stdlib) | احترام سياسة الموقع |

**التوصية:** إبقاء الـ Scraper خفيفاً (Extract → Clean → Standardize → Validate → Export)
وترك كل الـ Calculated Columns والـ Measures داخل Power BI كما طلبت — الـ Schema ثابت
لا تتغيّر أسماء أعمدته بين التشغيلات.

---

## 4) التشغيل

```bash
# 1) تثبيت الاعتماديات
pip install -r requirements.txt
python -m playwright install chromium        # مطلوب فقط للتشغيل الحيّ (run)

# 2) تجربة كاملة بدون إنترنت (تثبت أن الـ pipeline يعمل من طرف لطرف)
python main.py demo
#   → ينتج output/kuwait_car_market_<التاريخ>.xlsx من صفحات tests/fixtures

# 3) تشغيل حيّ على المصادر المفعّلة في config/sources.yaml
python main.py run
python main.py run --only mg_kuwait          # مصدر واحد فقط
python main.py export                         # إعادة تصدير Excel من المخزن الحالي

# 4) الاختبارات
python tests/test_core.py        # أو:  python -m pytest tests/ -q
```

> **ملاحظة بيئة:** تم بناء الأداة والتحقق من كامل الـ pipeline في بيئة **بدون وصول
> شبكي لمواقع السيارات** (الـ egress proxy يحجبها). لذلك يتم التشغيل الحيّ + معايرة
> الـ selectors + قياس نسبة الصح في بيئتك أنت حيث المواقع مفتوحة (راجع القسم التالي).
> نتيجة الاختبارات الآلية على العيّنات المضبوطة: **25/25 (100%)**.

---

## 5) المعايرة وقياس نسبة الصح (Accuracy) — قبل الإنتاج

المواقع الحقيقية قد تختلف selectorها عن الافتراضي. الخطوات:

1. **التقاط HTML حقيقي** لصفحة قائمة + صفحة تفاصيل + صفحة عروض واحفظها في
   `tests/fixtures/` (نفس الأسماء)، ثم شغّل `python main.py demo` لترى الاستخراج.
2. **ضبط الـ selectors** في `config/sources.yaml` (بلوك `selectors`) حتى تُستخرج
   الحقول صحيحة. لا حاجة لتعديل Python.
3. **توسيع الـ mappings** في `config/mappings.yaml` (ماركات/موديلات/ألوان… عربي وإنجليزي).
4. **قياس نسبة الصح رسمياً:**
   ```bash
   python main.py run                       # تشغيل حيّ
   python tools/validation_sample.py        # يسحب 20 إعلان + 10 سيارة رسمية → CSV
   # افتح كل URL في الـ CSV، عبّي عمود Correct_(Y/N)
   python tools/validation_score.py         # يطبع Accuracy % إجمالي + لكل حقل
   ```
5. **معيار الاعتماد:** لا نعتبر المصدر جاهزاً للإنتاج إلا عند **≥ 98% إجمالي**
   ولا يوجد حقل أقل من **90%**. غير ذلك: أعِد المعايرة وكرّر.

---

## 6) الـ Data Schema (7 Sheets)

أسماء الأعمدة الكاملة معرّفة مرّة واحدة في `core/schema.py` (ثابتة).

| Sheet | النوع | المحتوى |
|---|---|---|
| **Market_Listings** | Fact | إعلانات المستخدمين/المعارض (OpenSooq…) |
| **Official_Prices** | Fact | أسعار الوكلاء الرسميين للسيارات الجديدة |
| **Dealer_Offers** | Fact | العروض والحملات (خصومات/تمويل/هدايا) |
| **Vehicle_Master** | Dimension | قائمة موحّدة: Brand/Model/Variant/Body/Segment |
| **Sources** | Dimension | المواقع + آخر تشغيل + حالته |
| **Scraping_Log** | Audit | لكل تشغيل: صفحات/سجلات/أخطاء/الحالة |
| **Data_Quality** | Audit | كل مشكلة اكتُشفت (حقل/علم/شدّة/قيمة) |

**أعمدة التتبّع على كل صف Fact:** `Record_ID`, `Dedup_Key`, `Snapshot_Date`,
`Run_ID`, `Scrape_Date/Time`, `First_Seen_Date`, `Last_Seen_Date`, `Status`,
`Source_Name`, `Source_Type`, `Source_URL`, `Vehicle_Key`, `Data_Confidence`,
`Quality_Flag`, `Quality_Issue`.

**مبادئ أساسية مطبّقة:**
- **Raw + Normalized معاً** لكل الأسماء والألوان وناقل الحركة والهيكل
  (`Brand_Raw`/`Brand_Normalized`…) — لا نفقد الأصل أبداً.
- **السعر:** رقمي في `Price_KWD` فقط. `"Call us"` → `Price_KWD=NULL` والنص في
  `Price_Text`. `"Starting from 5,999"` → `Price_KWD=5999` و `Price_Type="Starting Price"`.
  الأرقام العربية والفواصل مدعومة.
- **التاريخ (Historical):** كل تشغيل يضيف Snapshot جديد ولا يستبدل القديم →
  تقدر تقارن Old Price مقابل New Price لاحقاً.
- **الحالة:** الإعلان الذي اختفى لا يُحذف؛ يُعلَّم `Status=Inactive` مع بقاء تاريخه.
- **Source_Type واضح:** `Marketplace - Private Seller` / `- Dealer` / `- Showroom`
  / `Official Dealer` / `Official Dealer Promotion` (نوع البائع يُستنتج من الإعلان،
  لا نعتبر الكل "User عادي").

### Data Quality flags (أمثلة)
`OK`, `CHECK_PRICE`, `MISSING_BRAND`, `MISSING_MODEL`, `CHECK_YEAR`,
`CHECK_MILEAGE`, `POSSIBLE_DUPLICATE`, `MODEL_BRAND_MISMATCH`, `PRICE_OUTLIER`,
`PRICE_JUMP` (تغيّر سعر كبير مقابل Snapshot سابق), `INCONSISTENT_PRICE`
(نفس السيارة بأسعار غريبة). **لا نحذف أبداً — نضع Flag فقط.**

### Data Confidence
`High` (سعر وكيل رسمي، أو إعلان واضح كامل) · `Medium` (نقص بعض الحقول) ·
`Low` (أخطاء، أو معلومة مستنتجة). لا نقوم بـ inference لو يسبب معلومة خاطئة.

---

## 7) الربط مع Power BI

1. `Get Data → Excel` واختر الملف من `output/`.
2. في Model view أنشئ العلاقات:
   - `Market_Listings[Vehicle_Key]  →  Vehicle_Master[Vehicle_Key]`
   - `Official_Prices[Vehicle_Key]  →  Vehicle_Master[Vehicle_Key]`
   - `Dealer_Offers[Vehicle_Key]    →  Vehicle_Master[Vehicle_Key]`
   - كل الجداول `[Source_Name] → Sources[Source_Name]`
3. استخدم `Snapshot_Date` كمحور زمني للـ Trends.
4. اعمل Measures عندك (متوسط السعر، فرق Official vs Market، عدد الإعلانات النشطة…).
   الأداة لا تعمل حسابات — تُبقي البيانات نظيفة وثابتة فقط.

---

## 8) الأخلاقيات والقانون (Scraping responsibly)

- يُحترم `robots.txt` قبل كل طلب (يمكن ضبطه في `sources.yaml`).
- Rate-limit + Retry + Timeout لكل طلب — لا طلبات عدوانية.
- User-Agent وصفي (عدّل بريد التواصل في `defaults.user_agent`).
- راجع Terms of Service لكل موقع؛ بعض المواقع تمنع الـ scraping أو توفّر API رسمي
  (يُفضّل استخدامه إن توفّر بشكل قانوني ومستقر).

---

## 9) خارطة إضافة مصدر جديد (بعد اعتماد v1)

1. أضف بلوك المصدر في `config/sources.yaml` (URLs + selectors + sanity).
2. إن كان يشبه موقعاً موجوداً، أعِد استخدام scraper موجود؛ وإلا أنشئ
   `scrapers/<name>.py` يرث `BaseScraper` وينفّذ `scrape()` + دوال `parse_*`.
3. سجّله في `scrapers/__init__.py`.
4. أضف ماركات/موديلات المصدر في `mappings.yaml`.
5. عايِر بـ fixtures ثم قِس Accuracy (قسم 5). المصادر المقترحة تالياً:
   Hatla2ee, 4Sale, ثم وكلاء Toyota/Nissan/Ford/Kia/Hyundai/Jetour.

---

## 10) الحالة الحالية

- ✅ البنية Modular كاملة + Schema ثابت (7 Sheets) + مخزن تاريخي.
- ✅ Normalization / Validation / Deduplication / Snapshots / Confidence.
- ✅ scraper OpenSooq + scraper MG Kuwait (أسعار + عروض) بعقد Fail-Loud.
- ✅ 25/25 اختبار offline ناجح + عيّنة Excel جاهزة (`sample_output/`).
- ⏳ التشغيل الحيّ + معايرة الـ selectors + نسبة الصح النهائية → في بيئتك
  (المواقع محجوبة في بيئة البناء الحالية).
