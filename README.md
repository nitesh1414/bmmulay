# B M Mulay & Co. — Chartered Accountants website & CMS

A complete, self-hosted website for **B M Mulay & Co.**, a chartered accountancy
practice in Nagpur (income tax return filing, income tax appeals, GST
registration and returns, GST appeals, audit and accounting).

Built with **PHP 8 and MySQL only** — no framework, no build step, no CDN calls.
Every page, style, script, font and image is served from this repository.

```
Public site  ·  home, services, about, insights (blog), contact, FAQ, legal pages
CMS          ·  posts, categories, services, pages, home sections, media,
                team, testimonials, FAQs, announcements, enquiries, settings
PWA          ·  installable app, offline reading, service worker, web manifest
Brand        ·  logo mark, lock-ups, favicons, iOS icon, social preview image
```

---

## 1. What is included

| Area | Details |
| --- | --- |
| **Brand** | SVG monogram mark (navy → teal gradient, cream `M`, gold rule), wordmark, stacked and inverse lock-ups, favicons 16/32/48, Apple touch icon, 192/512 maskable app icons, 1200×630 social card |
| **Design** | Editorial serif headings (Playfair Display), Manrope UI text, navy `#0A2540` / teal `#12504E` / gold `#D9A94A` / cream `#F6EFE1` palette, self-hosted woff2 fonts |
| **Mobile** | App-style layout: bottom tab bar with a raised centre action, slide-in sheet menu, sticky mobile call-to-action on articles, thumb-friendly forms, safe-area insets |
| **Blog** | Category filter, search, featured story, pagination, reading time, tags, per-post SEO/Open Graph, related posts, RSS feed, sitemap |
| **CMS** | Session login with lockout and remember-me, CSRF on every write, HTML/Markdown editor with live preview and draft autosave, image uploads (re-encoded, capped at 2000 px), enquiry inbox, editable site settings and home-page copy |
| **PWA** | `manifest.webmanifest`, service worker with precache + network-first HTML + stale-while-revalidate assets, offline fallback page, install prompt, offline strip |
| **SEO** | Canonical URLs, meta/OG/Twitter tags, JSON-LD (LegalService, Article, FAQPage, BreadcrumbList), `sitemap.xml`, `feed.xml`, `robots.txt` |
| **Hardening** | PDO prepared statements everywhere, `htmlspecialchars` output escaping, honeypot + timing trap + rate limit on the contact form, `.htaccess` rules for `/app`, `/config`, `/database`, `/storage`, non-executable `/uploads` |

---

## 2. Requirements

* PHP **8.1+** (8.3 recommended) with `pdo_mysql`, `mbstring`, `gd`, `fileinfo`
* MySQL **5.7+** or MariaDB **10.3+**
* Apache with `mod_rewrite` (an `.htaccess` is included) or Nginx (snippet below)
* Write access to `uploads/` and `storage/`

---

## 3. Install

```bash
# 1. Copy the project to your web root, then create the config
cp config/config.example.php config/config.php
```

Edit `config/config.php`:

```php
'app' => [
    'url'   => 'https://www.bmmulay.com',   // no trailing slash
    'debug' => false,                        // true only while developing
],
'db' => [
    'host' => 'localhost', 'port' => 3306,
    'name' => 'bmmulay', 'user' => '…', 'pass' => '…',
],
'admin' => [
    'name' => 'B M Mulay', 'email' => 'admin@bmmulay.com', 'password' => 'change-me-now',
],
```

```bash
# 2. Create the database and the schema + demo content
mysql -u root -p -e "CREATE DATABASE bmmulay CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p bmmulay < database/schema.sql     # optional: install.php does this too
php database/install.php                           # creates tables, admin user, demo content
```

```bash
# 3. Point Apache at the folder and make the writable directories
chmod -R 775 uploads storage
```

Open `https://your-domain/admin` and sign in with the administrator account from
`config/config.php`. **Change the password immediately** (My account → change
password) and set `app.debug` to `false`.

### Helper scripts

| Command | Purpose |
| --- | --- |
| `php database/install.php` | Create tables, administrator and demo content (idempotent) |
| `php database/create-admin.php` | Add another administrator |
| `php database/reset-password.php` | Reset an administrator password |
| `node tools/build-brand.mjs` | Regenerate every logo/icon from the SVG sources |
| `node tools/build-media.mjs` | Re-encode `assets/img/raw/*.png` into optimised WebP/JPG |

### Nginx

```nginx
server {
    root /var/www/bmmulay;
    index index.php;

    location / { try_files $uri $uri/ /index.php?$query_string; }

    location ~ ^/(app|config|database|storage|tools)/ { deny all; }
    location ~ ^/uploads/.*\.(php|phtml|phar)$ { deny all; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
}
```

---

## 4. Using the CMS

| Screen | What you can do |
| --- | --- |
| **Dashboard** | Published counts, new enquiries, recent edits, six-month activity chart |
| **Blog posts** | Create/edit with live preview, cover upload or media-library path, tags, schedule, feature toggle, delete |
| **Categories** | Name, slug, description, accent colour (used for the blog chips) |
| **Services** | Title, icon, summary, body, fee note, featured flag, ordering |
| **Pages** | Arbitrary HTML/Markdown pages at `/p/{slug}` (privacy, terms, engagement letter …) |
| **Home sections** | Edit the headline blocks, copy, images and calls to action on the home page |
| **Media library** | Drag-and-drop multi-upload, search, copy path, delete |
| **Team / Testimonials / FAQs / Announcements** | Add, edit and reorder the repeating blocks used across the site |
| **Enquiries** | Read contact-form submissions, move them through new → in progress → closed → spam, delete |
| **Site settings** | Site name, tagline, phones, WhatsApp, email, address, hours, socials, hero copy, statistics |
| **My account** | Rename, change email, change password |

Editor shortcuts: **Ctrl/⌘ + S** saves the form, **Tab** indents, the toolbar
wraps the selection in HTML tags, `{{asset:img/team-900.webp}}` expands to a
versioned asset URL, and drafts are kept in `localStorage` until saved.

---

## 5. Project layout

```
index.php                 Front controller (single entry point)
.htaccess                 Rewrite rules + directory hardening
app/
  bootstrap.php           Config, autoloader, session, error handling
  helpers.php             url(), asset(), e(), flash(), csrf_*(), formatting
  routes.php              Every public and admin route
  Core/                   DB, Router, View, Request, Auth, Settings, Upload,
                          Cache, Validator, Mailer, Seo, Markdown, Html
  Models/                 Post, Category, Service, Page, Content, Enquiry, Media
  Http/Controllers/       Public controllers + Admin/* CMS controllers
views/
  layouts/                site, admin, auth shells
  partials/               head (SEO), icons, pagination, service worker, admin nav
  pages/                  home, services, service, page, faq, contact, blog/*, offline
  admin/                  every CMS screen
  errors/                 404, 419, 500
assets/
  css/app.css  css/admin.css        Hand-written, mobile-first
  js/app.js    js/admin.js          Plain ES5, no dependencies
  brand/  fonts/  img/              Logo files, woff2 fonts, photography
database/
  schema.sql             17 tables, utf8mb4, indexes
  install.php            Installer (schema + admin + demo content)
  content/               Demo posts and pages as PHP data
storage/                  Session files (never web-served)
uploads/                  User uploads, YYYY/MM subfolders, no PHP execution
tools/                    Brand/media build scripts and the local preview harness
```

Database tables: `users`, `login_attempts`, `remember_tokens`, `settings`,
`services`, `categories`, `posts`, `tags`, `post_tags`, `pages`, `home_blocks`,
`team_members`, `testimonials`, `faqs`, `enquiries`, `media`, `announcements`.

---

## 6. Local preview without MySQL

The repository ships a small development harness that runs the **real**
application through PHP compiled to WebAssembly with SQLite standing in for
MySQL. It is for review only — production always uses MySQL.

```bash
npm install                        # once (php-wasm, sharp, fonts)
node tools/preview/build-db.mjs     # create database/preview.sqlite + demo data
node tools/preview/server.mjs       # http://localhost:8080
```

Sign in at `/admin/login` with `admin@bmmulay.com` / `Admin@12345`
(preview database only — this account is created by the installer from
`config/config.php` on a real deployment, so change it there).

The preview differences are contained in `config/preview-bootstrap.php` and the
`BMM_PREVIEW_SQLITE` branch in `app/Core/DB.php`; nothing in the application
code depends on them.

---

## 7. Going live checklist

1. `app.debug => false`, real `app.url`, real database credentials.
2. Change the administrator password; delete or rename `database/install.php`,
   `database/create-admin.php` and `database/reset-password.php` from the server.
3. Serve over HTTPS (the session cookie is marked `secure` automatically).
4. Set up the mail transport in `config/config.php` (`mail` or `smtp`) so enquiry
   notifications reach the office inbox.
5. Submit `https://your-domain/sitemap.xml` to Google Search Console.
6. Install the PWA on a phone and confirm the offline page, then check the
   Lighthouse PWA and accessibility panels.

---

## 8. Credits

Content, brand mark, layout, CSS, JavaScript and PHP written for this project.
Photography generated for the practice; fonts are Playfair Display and Manrope
(SIL Open Font License), self-hosted from `assets/fonts/`.

© B M Mulay & Co. — Chartered Accountants, Nagpur. All rights reserved.
