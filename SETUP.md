# Coalition Technologies WordPress Skills Test

## Project Overview

WordPress site for `coalitiontest.local` with a custom theme converting the CT_SkillTest PSD design into a responsive template.

## Requirements Met

- [x] Vhost hostname: `coalitiontest.local`
- [x] WordPress installed with URL `http://coalitiontest.local`
- [x] Username: `coalitiontest` / Password: `wordpresstest`
- [x] Custom theme based on Underscores: `coalitiontheme`
- [x] `homepage.php` template created
- [x] Theme Settings page (no plugin) — logo, phone, address, fax, social links
- [x] WordPress menu support
- [x] Contact Form 7 integration
- [x] Manageable page content via WordPress editor

## Local Setup (Laragon — Recommended for Windows)

### 1. Install Laragon

Download from [https://laragon.org/download/](https://laragon.org/download/) and install.

### 2. Configure Virtual Host

1. Copy this entire `coalition-wordpress` folder to:
   ```
   C:\laragon\www\coalitiontest
   ```

2. In Laragon: **Menu → Apache → sites-enabled → coalitiontest.test** (or create vhost)

3. Add to `C:\Windows\System32\drivers\etc\hosts`:
   ```
   127.0.0.1 coalitiontest.local
   ```

4. Create Apache vhost in Laragon pointing `coalitiontest.local` to the project folder.

### 3. Create Database

In Laragon → MySQL → create database: `coalitiontest_db`

### 4. Install WordPress

1. Visit `http://coalitiontest.local`
2. Complete the 5-minute install:
   - **Site Title:** Coalition Skills Test
   - **Username:** coalitiontest
   - **Password:** wordpresstest
   - **Email:** your@email.com
3. Ensure Site URL and Home URL are: `http://coalitiontest.local`

### 5. Post-Install Setup

**Option A — WP-CLI (fastest):**
```bash
cd C:\laragon\www\coalitiontest
wp plugin activate contact-form-7
wp eval-file setup-wordpress.php
```

**Option B — Manual in WP Admin:**
1. **Appearance → Themes** → Activate **Coalition Theme**
2. **Plugins** → Activate **Contact Form 7**
3. **Appearance → Theme Settings** → Fill in logo, phone, address, fax, social links
4. **Pages → Add New** → Title: "Homepage", assign template "Homepage"
5. Add page content + CF7 shortcode: `[contact-form-7 id="1" title="Contact Form"]`
6. **Settings → Reading** → Static page → Homepage
7. **Appearance → Menus** → Create "Primary Menu", assign to Primary location

### 6. Export for Submission

```bash
# Export database
wp db export coalitiontest_db.sql

# Or via phpMyAdmin: Export → coalitiontest_db.sql
# Place the .sql file in the WordPress root folder
```

Zip the entire WordPress folder (including `coalitiontest_db.sql` in root) and upload.

## Theme Structure

```
wp-content/themes/coalitiontheme/
├── style.css              # Theme header + PSD design styles
├── functions.php          # Theme setup, widgets, helpers
├── homepage.php           # Homepage template (Template Name: Homepage)
├── header.php             # Topbar, logo, navigation
├── footer.php
├── page.php
├── index.php
├── 404.php
├── inc/
│   └── theme-settings.php # Settings API theme options page
├── js/
│   ├── navigation.js      # Mobile menu toggle
│   └── admin-settings.js  # Logo media uploader
└── template-parts/
    ├── content.php
    └── content-none.php
```

## Theme Settings (Appearance → Theme Settings)

| Field | Description |
|-------|-------------|
| Logo Image | Media upload for site logo |
| Phone Number | Displayed in topbar and contact block |
| Address Information | Multi-line address |
| Fax Number | Displayed in contact block |
| Facebook/Twitter/LinkedIn/Pinterest URLs | Social media links |

## Design Notes

The PSD design (CT_SkillTest_v1) features:
- Orange topbar (#ff6200) with phone and login/signup links
- Logo and primary navigation
- Breadcrumb navigation
- Page title and editable content area
- Two-column contact widget layout
- Contact Form 7 integration
- Social media icon links
- Fully responsive mobile layout

## Credentials

| Setting | Value |
|---------|-------|
| Site URL | http://coalitiontest.local |
| Admin User | coalitiontest |
| Admin Password | wordpresstest |
| DB Name | coalitiontest_db |
