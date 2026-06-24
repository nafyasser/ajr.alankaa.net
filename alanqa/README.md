# Al-Anqa Foundation Website

**مؤسسة العنقاء للتعليم والتنمية — Al-Anqa Foundation for Education & Development**

A complete bilingual (English / Arabic) website for Al-Anqa Foundation, a Syrian
non-profit in Damascus serving children with disabilities. Built with **plain PHP
(PDO) + MySQL** — no frameworks, no build step, no command line required. Designed
to upload straight to **DirectAdmin / cPanel shared hosting** and work out of the box.

- **Public site:** homepage, about, programs, our work, single project, stories,
  single story, gallery, partners, contact, donate, volunteer, book-a-visit.
- **Admin panel** (`/admin/`): dashboard + full content management.
- **Family portal** (`/user/`): accounts for beneficiary families to view
  appointments and session reports.

---

## 1. What's in the box

```
index.php            Homepage
.htaccess            Pretty URLs + security
includes/            Shared PHP (config, DB, header, footer, translations)
pages/               All public sub-pages
api/                 Form handlers (contact, donate, book, volunteer, newsletter)
admin/               Admin dashboard + content management
user/                Family portal
sql/schema.sql       Full database + seed content (programs, projects, 10 stories)
assets/              CSS, JS, images, uploads
README.md            This file
```

---

## 2. Setup on DirectAdmin (step by step)

You do **not** need any command-line access. Everything is done through the
DirectAdmin / cPanel control panel and phpMyAdmin.

### Step 1 — Upload the files
1. Compress this `alanqa` folder into a `.zip` (or use the provided `alanqa.zip`).
2. In DirectAdmin open **File Manager** → go into `public_html`.
3. Upload the zip and **Extract** it.
   - To serve the site at your main domain, move the *contents* of `alanqa/`
     directly into `public_html/` (so `index.php` sits in `public_html/`).
   - To serve it under a test path like `yourdomain.com/test`, put the contents
     into `public_html/test/` instead (then set `BASE_URL` to `/test` — see Step 4).

### Step 2 — Create the database
1. In DirectAdmin open **MySQL Management** → **Create new Database**.
2. Choose a database name, a username and a strong password. Write them down.
   DirectAdmin usually prefixes them, e.g. `youracct_alankaa` / `youracct_user`.

### Step 3 — Import the database tables + content
1. Open **phpMyAdmin** (link in DirectAdmin), select your new database on the left.
2. Click the **Import** tab → **Choose File** → select `sql/schema.sql` → **Go**.
3. You should see all tables created and seeded with programs, projects and
   10 sample stories. (The schema is `utf8mb4`, so Arabic content imports correctly.)

### Step 4 — Enter your database credentials
1. In File Manager open **`includes/config.php`** (Edit).
2. Set these to match Step 2:
   ```php
   define('DB_NAME', 'youracct_alankaa');
   define('DB_USER', 'youracct_user');
   define('DB_PASS', 'your_password_here');
   ```
3. If you uploaded into a subfolder (e.g. `/test`), also set:
   ```php
   define('BASE_URL', '/test');   // no trailing slash; empty '' for the domain root
   ```
4. For the live site, turn off debug output:
   ```php
   define('DEBUG_MODE', false);
   ```
5. Save.

### Step 5 — Set folder permissions
- In File Manager, set permissions on **`assets/uploads/`** to **755**
  (so the admin can upload images). Right-click → Permissions / chmod → `755`.

### Step 6 — Log in to the admin panel
1. Visit **`https://yourdomain.com/admin/login.php`**
   (or `/test/admin/login.php` if in a subfolder).
2. Default credentials:
   - **Username:** `admin`
   - **Password:** `admin123`

### Step 7 — Change the admin password immediately ⚠️
- Go to **Settings** in the admin sidebar and change the admin password right away.
  Leaving the default password is a security risk.

### Step 8 — Update your site settings
- Still under **Settings**, review the site name, phone, email, address (EN + AR),
  working hours and Facebook URL. These appear across the public site and footer.

### Step 9 — Add / edit content
- The site already ships with programs, projects and 10 stories so it looks complete
  on day one. Use the admin panel to add or edit **Stories, Programs, Projects**, and
  to manage **Donations, Bookings, Volunteers, Messages, Newsletter** and **Families**.

You're live. 🎉

---

## 3. Logins & roles

| Area          | URL                    | Default login            |
|---------------|------------------------|--------------------------|
| Admin panel   | `/admin/login.php`     | `admin` / `admin123`     |
| Family portal | `/user/login.php`      | Families register, then an admin activates the account in **Admin → Families** |

> New family accounts are **inactive until an admin approves them** (Admin → Families →
> verify / activate). This keeps the portal limited to real beneficiary families.

---

## 4. Languages

- The site is bilingual **English (default) / Arabic**.
- Visitors switch with the language button in the navigation (`?lang=ar` / `?lang=en`).
- The choice is remembered with a session and a 1-year cookie.
- Arabic pages render right-to-left (`dir="rtl"`).
- All database content has English (`_en`) and Arabic (`_ar`) fields — edit both in
  the admin panel.

---

## 5. Adding the real logo

Drop these PNG files into **`assets/images/`** and they are picked up automatically
(until then, a styled phoenix SVG placeholder is shown):

- `logo.png` — phoenix bird only, transparent PNG (~1180×760).
- `logo-full.png` — phoenix with Arabic text below (used in the footer).
- `favicon.png` — small phoenix, 128px.

---

## 6. Security notes

- All database access uses **PDO prepared statements**.
- Every form is protected with a **CSRF token**.
- Passwords are stored with **`password_hash()`** (bcrypt) and checked with
  `password_verify()`.
- All output is escaped with `htmlspecialchars()`.
- The `includes/` and `sql/` folders are blocked from direct web access
  (via `.htaccess`), and the uploads folder cannot execute scripts.
- Set **`DEBUG_MODE` to `false`** on the live server so errors are never shown
  to visitors.

---

## 7. Requirements

- PHP **7.4+** (tested up to PHP 8.4) with PDO + `pdo_mysql`.
- MySQL **5.7+** / MariaDB.
- Apache with `mod_rewrite` (standard on DirectAdmin) for the pretty URLs —
  the site also works without it (links use real `.php` paths as a fallback).

---

## 8. Troubleshooting

- **"Database connection failed"** → re-check `DB_NAME`, `DB_USER`, `DB_PASS` in
  `includes/config.php`. On DirectAdmin these almost always include your account
  prefix (e.g. `myacct_`).
- **Arabic shows as `?????`** → make sure you imported `schema.sql` (it sets the
  `utf8mb4` charset). The database/columns must be `utf8mb4`.
- **Broken styles / links in a subfolder** → set `BASE_URL` in `config.php` to your
  subfolder path (e.g. `/test`).
- **Can't upload images in admin** → set `assets/uploads/` permission to `755`.
- **Blank white page** → temporarily set `DEBUG_MODE` to `true` in `config.php` to
  see the error, fix it, then set it back to `false`.

---

© Al-Anqa Foundation for Education & Development · Damascus, Syria · Established 2024.
