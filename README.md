# Veterinary Clinic – DQTEST

Bilingual website (English and Arabic) for **VETERINARY CLINIC– DQTEST LLC** in Al Buraymi, Oman. It is plain PHP 8, MySQL, and Bootstrap 5, meant for XAMPP and for ordinary shared hosting (Apache + PHP + MySQL).

The public site speaks English (left to right) and Arabic (right to left). Staff tools at `/admin` are in English.

## Replace these placeholders before launch

The clinic’s real phone, WhatsApp, email, hours, and emergency number were not provided, so the database ships with obvious stand-ins. Change them in **Staff → Settings**. They are not real contact details.

| Setting | Placeholder |
| --- | --- |
| Phone | +968 0000 0000 |
| WhatsApp | +968 9000 0000 |
| Email | info@dqtest-vet.example |
| Emergency | +968 9000 0001 |
| Hours | Sunday–Thursday, 8:00–13:00 and 16:00–20:00. Friday and Saturday: emergency line only. |

The Arabic slogan is editable in the same screen:

- English: Prevent • Protect • Heal / For Every Animal
- Arabic: نقي • نحمي • نعالج / من أجل كل حيوان

Team profiles on the About page and the three reviews on the home page are sample layout text. Replace the team copy in `lang/en.php` and `lang/ar.php` (`about.team`, `home.stories`) with real people and real words.

Logos are placeholders in `assets/img/logo-cat.png` and `assets/img/logo-camel.png` (WebP copies sit beside them). Drop in your final artwork with the same file names.

## Requirements

- PHP 8.0 or newer, with `pdo_mysql`, `mbstring`, and `gd`
- MySQL 5.7+ or MariaDB 10.3+
- Apache with `mod_rewrite` (or PHP’s built-in server for a local preview)

## XAMPP

1. Copy this project into a folder such as `C:\xampp\htdocs\dqtest` (or the Mac/Linux equivalent).
2. Start Apache and MySQL from the XAMPP control panel.
3. Open phpMyAdmin and import `database.sql`. That creates the database `dqtest_vet` and the sample content.
4. Default `config/config.php` expects user `root` with an empty password, which is the usual XAMPP setup. If your MySQL user is different, copy `config/local.example.php` to `config/local.php` and edit it. Do not put production passwords in `config.php`.
5. If the site is not at the domain root, set `base_path` in `config/local.php` (for example `'/dqtest'`) and uncomment `RewriteBase` in `.htaccess` with the same path.
6. Visit `http://localhost/dqtest/en/` (adjust the folder name).
7. Staff login: `http://localhost/dqtest/admin/login.php`
   - Username: `admin`
   - Password: `ChangeMe!2026`
   - Change that password under Settings on the first login.

`AllowOverride` must allow `.htaccess` so the clean URLs (`/en/about`, `/ar/services/...`) work. In XAMPP that is usually already true for `htdocs`.

## Shared hosting

1. Create a MySQL database and user in the hosting panel. Grant that user all rights on the database.
2. If the host lets you create a database from SQL, import `database.sql` as it is. If the panel already created the database, delete the `CREATE DATABASE` and `USE` lines at the top of the file, select your database, and import the rest.
3. Upload the project files so `index.php` and `.htaccess` sit in `public_html` (or the subdomain folder).
4. Create `config/local.php` from `config/local.example.php` with the host, database name, user, and password. Set `mail.from` to an address on your domain so `mail()` is accepted.
5. Confirm `mod_rewrite` is on. If the host uses a subfolder, set `base_path` and `RewriteBase` as above.
6. Make sure PHP can write to `assets/img/uploads` and `storage` (usually `755` on the directory is enough when PHP runs as your user).
7. Open `/admin/login.php`, change the password, and replace the placeholder contact details.

Direct requests to `config/`, `includes/`, `lang/`, `storage/`, and `database.sql` are refused by `.htaccess`.

## Quick preview without Apache

From the project folder, with MySQL already imported:

```bash
php -S 127.0.0.1:8941 router.php
```

Then open `http://127.0.0.1:8941/en/`. The router file is only for this built-in server. Apache ignores it.

## How language works

- English is the default. Arabic sets `dir="rtl"` and loads Bootstrap’s RTL build.
- The header switcher stores the choice in a cookie (`dq_lang`) and the session.
- Clean URLs look like `/en/contact` and `/ar/blog/first-vaccines-for-a-kitten`.
- Static interface text lives in `lang/en.php` and `lang/ar.php`. Pages call `t('nav.home')`.
- Services and blog posts live in MySQL with separate English and Arabic columns.

## Forms and email

Contact messages and appointment requests are saved in MySQL and a plain-text email is attempted with PHP `mail()` to the clinic address in Settings. If mail is not configured, the request is still saved and a copy is appended to `storage/mail.log`.

Forms include a CSRF token, a hidden honeypot field, server-side checks, and a simple rate limit. They post with `fetch` when JavaScript is available, and as a normal form when it is not.

## Staff area

`/admin` lets you:

- edit services and blog notes in both languages, with image upload (stored as WebP, max 2 MB)
- edit categories
- read, mark (`new` / `confirmed` / `done`), and delete messages and appointment requests
- edit site settings and change the staff password

The rich text editor (Quill) is loaded from a CDN and needs JavaScript.

## Testing checklist

- [ ] Home, About, Services, a service page, Contact, Blog, and a blog post open in English
- [ ] The same pages open in Arabic, right to left, with Cairo and Bootstrap RTL
- [ ] The language switch keeps you on the same page
- [ ] Contact form: success, missing fields, and the honeypot
- [ ] Appointment form from the header and from the contact page
- [ ] Blog topic filter and page 2
- [ ] Staff login, edit a service, upload an image, mark a message, change a setting
- [ ] `/sitemap.xml` and `/robots.txt`
- [ ] A phone-width layout: menu, buttons, and the WhatsApp button
- [ ] Keyboard: skip link, visible focus, form labels

## Project map

```
index.php, about.php, services.php, service.php, contact.php, blog.php, post.php
admin/          Staff login and editing
assets/         CSS, JavaScript, logos, uploads
config/         config.php and optional local.php
includes/       Header, footer, database, forms
lang/           en.php and ar.php
database.sql    Schema and sample content
```
