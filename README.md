# Taste of Punjab

A PHP & MySQL restaurant web application with customer ordering, table reservations, reviews, user accounts, and an admin management portal.

---

## 1. Local Development (WAMP Server 2.4)

1. Place the project folder at `C:\wamp\www\taste-of-punjab`.
2. Start **WAMP Server** (ensure both **Apache** and **MySQL** services are running).
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin/`) and import `database/taste_of_punjab.sql`.
4. Visit:
   - Website: `http://localhost/taste-of-punjab/`
   - Admin Panel: `http://localhost/taste-of-punjab/admin/`

`config/db.php` automatically defaults to WAMP settings (`127.0.0.1`, port `3306`, user `root`, empty password, database `taste_of_punjab`) when no environment variables are set.

---

## 2. Hosting Online for a Public Link

> **Note:** GitHub / GitHub Pages only hosts static HTML/CSS/JS files and cannot run PHP or MySQL. Use one of the options below to get a live public URL.

### Option A: Deploy from GitHub with Docker (Railway / Render / Koyeb)

This repository includes a `Dockerfile` and environment-variable database configuration in `config/db.php`.

1. Create a **MySQL** database service on your cloud host (for example, Railway MySQL or a managed MySQL provider).
2. Create a new **Web Service** connected to your GitHub repository (`Heet6162/taste-of-punjab`, branch `develop` or `main`). It will auto-detect `Dockerfile`.
3. Configure these environment variables on the web service:
   - `DB_HOST` (or `MYSQLHOST`)
   - `DB_PORT` (or `MYSQLPORT`, usually `3306`)
   - `DB_USER` (or `MYSQLUSER`)
   - `DB_PASS` (or `MYSQLPASSWORD`)
   - `DB_NAME` (or `MYSQLDATABASE`)
   - `AUTO_IMPORT_SQL=true` *(automatically imports `database/taste_of_punjab.sql` on first boot if the `categories` table does not exist yet)*
4. Deploy — the platform will build the container and give you a live HTTPS URL.

### Option B: Traditional PHP + MySQL Hosting (InfinityFree / Hostinger / cPanel)

1. Upload all project files to `htdocs/` or `public_html/`.
2. Create a MySQL database and user in your hosting control panel.
3. Open phpMyAdmin, select your created database, and import `database/taste_of_punjab.sql` *(remove the `CREATE DATABASE` and `USE taste_of_punjab;` lines at the top if your host assigns a fixed database name)*.
4. Update `$DB_HOST`, `$DB_USER`, `$DB_PASS`, and `$DB_NAME` in `config/db.php` with your host's credentials (or set them via server environment variables).

### Option C: Local Docker Compose

```bash
docker compose up --build
```

Then open `http://localhost:8080/`.

---

## 3. Supabase Files Included in This Repository

* `database/taste_of_punjab_supabase.sql` — PostgreSQL schema and seed data ready to run in **Supabase SQL Editor** (`https://supabase.com/dashboard/project/jrzyipvdofccysmsnaul/sql/new`).
* `config/supabase.js` — Client configuration pre-filled with the Supabase project URL (`https://jrzyipvdofccysmsnaul.supabase.co`). Add your public `anon` key from **Project Settings → API** if building a JS frontend.
* `.env.example` — Sample environment variables for MySQL/Docker and Supabase.
* *(Local WAMP PHP + MySQL continues to use `config/db.php` and `database/taste_of_punjab.sql` unchanged.)*
