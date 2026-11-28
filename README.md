# JR Web Services: portfolio website

A portfolio website where visitors can see services, prices and sample work, and send an inquiry.

| Part | Tech | Folder | Runs at |
|---|---|---|---|
| Website | React (Vite) + Tailwind CSS + React Router | `frontend/` | http://localhost:5173 |
| API | Laravel 13 (REST API only) + Sanctum | `backend/` | http://127.0.0.1:8000/api |
| Database | MySQL 8 (Laragon) | database `business_db` | 127.0.0.1:3306 |

---

## What you need

- **Laragon** (it includes PHP, Composer and MySQL)
- **Node.js 20+** and npm

The easiest way to run the commands below is Laragon's own terminal (**Laragon → Terminal**), because PHP and Composer are already on its PATH. Check them:

```bash
php -v
composer -V
node -v
```

---

## Setup (Windows)

### 1. Start MySQL

Open **Laragon** and click **Start All**. MySQL should show as running on port 3306.

Then click **Database** (opens HeidiSQL, or phpMyAdmin if you set it up) and make sure a database called **`business_db`** exists.
If not, right-click the connection → **Create new → Database**, name it `business_db`, collation `utf8mb4_unicode_ci`.
Or, in the Laragon terminal:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS business_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Don't create any tables by hand; Laravel does that in step 3.

### 2. Set up the backend (Laravel API)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

> `cp` works in the Laragon terminal. In plain Command Prompt, use `copy .env.example .env` instead.

Open `backend/.env` and check these lines:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=business_db
DB_USERNAME=root
DB_PASSWORD=

FRONTEND_URL=http://localhost:5173

ADMIN_NAME="JR Admin"
ADMIN_EMAIL=admin@jfwebservice.com
ADMIN_PASSWORD=change-me      # <-- change this to your own strong password
```

Laragon's default MySQL user is `root` with an **empty** password. If you set a MySQL password, put it in `DB_PASSWORD`.

### 3. Create the tables and starting content

```bash
php artisan migrate --seed
```

This creates the tables (`packages`, `projects`, `faqs`, `inquiries`, `users`, …) and fills them with:
- all packages, custom systems and add-ons with the prices from `CLAUDE.md`
- the 8 sample designs (7 websites/stores + the StockWise inventory system)
- the FAQ answers
- your admin account (from `ADMIN_EMAIL` / `ADMIN_PASSWORD`)

Seeders are safe to run again (`php artisan db:seed`). They update existing rows instead of duplicating them.
Note: running the seeders again **resets the seeded prices** to the values in `database/seeders/PackageSeeder.php`. If you changed prices in the admin area, don't re-run `PackageSeeder`.

### 4. Start the API

```bash
php artisan serve
```

Leave this terminal open. Check it works: http://127.0.0.1:8000/api/packages should show JSON.

### 5. Set up and start the website (React)

Open a **second** terminal:

```bash
cd frontend
npm install
cp .env.example .env
npm run dev
```

`frontend/.env` contains the API address:

```env
VITE_API_URL=http://127.0.0.1:8000/api
```

Open **http://localhost:5173** in your browser.

---

## Getting inquiries by email

Every time someone sends the contact form, the message is saved in the database **and** emailed to
`INQUIRY_NOTIFY_EMAIL` (in `backend/.env`). Press **Reply** in your email app to answer the visitor directly.

Emails are sent with Gmail. To turn this on:

1. Turn on **2-Step Verification** for your Google account.
2. Create an **App Password**: https://myaccount.google.com/apppasswords (name it "JR Web Services").
3. In `backend/.env`, paste the 16-character password (without spaces) and switch the mailer to SMTP:

   ```env
   MAIL_MAILER=smtp
   MAIL_PASSWORD=abcdabcdabcdabcd
   ```

4. Run `php artisan config:clear`, then send a test message through the contact form.

While `MAIL_MAILER=log`, emails are written to `backend/storage/logs/laravel.log` instead of being sent (handy for testing).
If sending ever fails, the inquiry is still saved and visible in the admin area, and the error is written to that log.

> Messenger chats are handled by Facebook, not this website. To get those by email, turn on email notifications in your Facebook Page settings.

---

## The admin area

1. Go to **http://localhost:5173/admin**
2. Log in with the `ADMIN_EMAIL` and `ADMIN_PASSWORD` from `backend/.env`
3. You can:
   - see all inquiries, filter by status (new / contacted / closed) and search
   - open an inquiry, reply by email, change its status or delete it
   - **Packages & prices:** change names, prices, features, the "Most Popular" label, or hide a package. The website updates right away, no code needed.

**Changed your admin password in `.env`?** Run `php artisan db:seed --class=AdminUserSeeder` to apply it.

The login uses a Laravel Sanctum token that lasts 7 days and is kept only for the browser tab (sessionStorage).

---

## API endpoints

| Method | URL | What it does |
|---|---|---|
| GET | `/api/packages` | Active packages. Optional `?category=website\|store\|system\|addon` |
| GET | `/api/projects` | Published sample projects |
| GET | `/api/projects/{slug}` | One project |
| GET | `/api/faqs` | Active FAQs |
| POST | `/api/inquiries` | Send an inquiry (validated, 5 per minute and 20 per day per IP, honeypot spam check) |
| POST | `/api/admin/login` | Admin login, returns a token (5 attempts per minute) |
| GET | `/api/admin/inquiries` | List inquiries (`?status=`, `?search=`, `?page=`) · needs token |
| GET / PATCH / DELETE | `/api/admin/inquiries/{id}` | View, change status, delete · needs token |
| GET | `/api/admin/packages` | All packages, including hidden ones · needs token |
| PATCH | `/api/admin/packages/{id}` | Edit a package · needs token |

---

## Where things are

```
backend/
  app/Http/Controllers/Api/        public API controllers
  app/Http/Controllers/Api/Admin/  admin API (login, inquiries, packages)
  app/Http/Requests/               validation (StoreInquiryRequest, UpdatePackageRequest)
  app/Http/Resources/              JSON output (API Resources)
  app/Providers/AppServiceProvider.php   rate limits
  config/cors.php                  which websites may call the API
  database/migrations/             table definitions
  database/seeders/                starting content (prices, projects, FAQs, admin)
  public/images/projects/          sample design screenshots (WebP)

frontend/
  src/index.css                    design tokens (colors, fonts) for Tailwind v4 (`@theme`)
  src/components/sections/         home page sections (Hero, Pricing, Work, Contact, …)
  src/components/ui/               logo, icons, price, device mockup, reveal animation
  src/pages/                       Home, project page, 404, admin pages
  src/lib/api.js                   axios client (reads VITE_API_URL)
```

**Images:** the database stores paths like `images/projects/merienda-box-d.webp`, not full URLs.
The API turns them into full URLs using `APP_URL`, so nothing in the database changes when you deploy.
The screenshots are WebP copies of `posts/samples/shots/` (about 1.5 MB in total instead of 10 MB).
To add a project, put `<slug>-d.webp` (1440×900), `<slug>-m.webp` (500×1083) and `<slug>-thumb.webp` (720×450) in `backend/public/images/projects/` and add a row to `ProjectSeeder.php`.

**Fonts:** Fraunces (headings) and Poppins (body) are installed with npm, so no Google Fonts request is made.
Neither font has the **₱** sign, so Noto Sans fills it in automatically.

---

## Troubleshooting

| Problem | Fix |
|---|---|
| `SQLSTATE[HY000] [2002]` / connection refused | MySQL isn't running. Click **Start All** in Laragon. |
| `Unknown database 'business_db'` | Create the database (step 1). |
| `php` or `composer` not found | Use **Laragon → Terminal**, or add Laragon's PHP folder (`C:\laragon\bin\php\...`) to your PATH. |
| Website shows "Cannot reach the server" | `php artisan serve` isn't running, or `VITE_API_URL` is wrong. Restart `npm run dev` after editing `.env`. |
| CORS error in the browser console | The site must be opened at `http://localhost:5173` (or `127.0.0.1:5173`). For another address, add it to `FRONTEND_URL` in `backend/.env` (comma separated) and run `php artisan config:clear`. |
| "Too many messages" when testing the form | That's the spam limit (5 per minute). Wait a minute. |
| Changed `.env` but nothing happened | Run `php artisan config:clear`. |
| The site feels slow locally | `php artisan serve` handles one request at a time on Windows. It's fine for development; a real host (Apache/Nginx) is much faster. |

---

## Building for production

```bash
cd frontend
npm run build       # creates frontend/dist/ (static files you can upload)
```

When you deploy, set `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false` and `FRONTEND_URL` in the backend `.env`,
and `VITE_API_URL` in the frontend `.env` before building.
Configure the web server to send every route to `index.html` (so `/work/...` and `/admin` work on refresh).
