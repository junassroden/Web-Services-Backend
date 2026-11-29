# JR Web Services: portfolio website

A portfolio website for **JR Web Services** where visitors can see services, prices and sample work, and send an inquiry
through the contact form or the floating **Chat with us** widget. Every inquiry is saved and emailed to the owner.

Live site: **https://jr-web-services.onrender.com**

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

## Security notes (read first)

- **Never commit `.env` files** (`backend/.env`, `frontend/.env`). They are listed in `.gitignore`. Only `.env.example` files belong in the repository.
- **Never put real emails, passwords, app passwords or API keys in this README.** Use placeholders like `your-email@example.com`.
- Use a **strong, unique** `ADMIN_PASSWORD`. Never keep a default or example value.
- If a real password or key was ever pushed to GitHub, **change it right away**. Removing it from the file is not enough, because it stays in the git history.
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

Open `backend/.env` (it stays on your computer only) and fill in these lines with your own values:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=business_db
DB_USERNAME=root
DB_PASSWORD=

SITE_URL=https://your-site-url
FRONTEND_URL=http://localhost:5173,https://your-site-url   # sites allowed to call the API (CORS)

INQUIRY_NOTIFY_EMAIL=your-email@example.com   # where new inquiries are emailed
INQUIRY_AUTOREPLY=true                        # send visitors a short "we got your message" email

ADMIN_NAME="Your Name"
ADMIN_EMAIL=your-email@example.com
ADMIN_PASSWORD=                               # set your own strong password (never share or commit it)
```

Laragon's default MySQL user is `root` with an **empty** password. If you set a MySQL password, put it in `DB_PASSWORD`.

### 3. Create the tables and starting content

```bash
php artisan migrate --seed
```

(Already set up before? Just run `php artisan migrate` to add new tables/columns. It never deletes your data.)

This creates the tables (`packages`, `projects`, `faqs`, `inquiries`, `users`, …) and fills them with:
- all packages, custom systems and add-ons with the prices in `database/seeders/PackageSeeder.php`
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

Every inquiry, from the **contact form** or the **chat widget**, is:
1. saved in the database first (so a message is never lost), then
2. emailed to `INQUIRY_NOTIFY_EMAIL` with the subject `New inquiry from {name}: {package or "General"}`.
   **Reply-To is the visitor**, so pressing **Reply** in Gmail answers them directly. The email has a **View in admin** button.
3. If `INQUIRY_AUTOREPLY=true`, the visitor also gets a short "Thanks! JR Web Services received your message" email.
Emails are sent right after the visitor gets their response, so the form stays fast and no queue worker is needed.
If sending fails, the error is written to `backend/storage/logs/laravel.log` and the inquiry is still in the admin area.

### Turn on Gmail sending (one time)

Gmail needs an **App Password** (not your normal password):

1. Open your **Google Account → Security**.
2. Turn on **2-Step Verification**.
3. Go to **App passwords** (https://myaccount.google.com/apppasswords), create one named "JR Web Services", and copy the 16-character code.
4. In `backend/.env` (this file is never uploaded to GitHub), set:
```env
MAIL_MAILER=smtp
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-16-character-app-password   # no spaces; keep it secret
```

5. Run `php artisan config:clear`.
6. Test it:
```bash
php artisan mail:test
```

   You should receive a sample "New inquiry" email (check Spam the first time).

While `MAIL_MAILER=log`, emails are written to `backend/storage/logs/laravel.log` instead of being sent (handy for testing).

> Messenger chats on Facebook don't go through this website. To get those by email, turn on email notifications in your Facebook Page settings.

---

## The admin area

1. Go to **http://localhost:5173/admin**
2. Log in with the `ADMIN_EMAIL` and `ADMIN_PASSWORD` you set in `backend/.env`
3. You can:
   - see all inquiries, filter by status (new / contacted / closed) and search
   - see where each one came from: **Contact form** or **Chat widget**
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
| POST | `/api/inquiries` | Send an inquiry from the form or chat (`source=contact_form\|chat_widget`; validated, 5 per minute and 20 per day per IP, honeypot spam check) |
| POST | `/api/admin/login` | Admin login, returns a token (5 attempts per minute) |
| GET | `/api/admin/inquiries` | List inquiries (`?status=`, `?source=`, `?search=`, `?page=`) · needs token |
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
  app/Mail/                        NewInquiryNotification (to you) + InquiryAutoReply (to the visitor)
  app/Console/Commands/SendTestMail.php   php artisan mail:test
  resources/views/mail/            email templates
  resources/views/vendor/mail/html/  email header (</JR> logo) + jr.css theme
  config/site.php                  site URL, Messenger, Facebook, email (from .env)
  app/Providers/AppServiceProvider.php   rate limits
  config/cors.php                  which websites may call the API
  database/migrations/             table definitions
  database/seeders/                starting content (prices, projects, FAQs, admin)
  public/images/projects/          sample design screenshots (WebP)

frontend/
  src/index.css                    design tokens (colors, fonts) for Tailwind v4 (`@theme`)
  src/components/sections/         home page sections (Hero, Pricing, Work, Contact, …)
  src/components/ChatWidget.jsx    floating "Chat with us" button and panel
  src/components/ui/               logo, icons (lucide-react), price, reveal animation
  src/lib/site.js                  ALL public links in one place: site URL, Messenger, Facebook, email
  src/pages/                       Home, project page, 404, admin pages
  src/lib/api.js                   axios client (reads VITE_API_URL)
```

**Images:** the database stores paths like `images/projects/merienda-box-d.webp`, not full URLs.
The API turns them into full URLs using `APP_URL`, so nothing in the database changes when you deploy.
The screenshots are WebP copies of `posts/samples/shots/` (about 1.5 MB in total instead of 10 MB).
To add a project, put `<slug>-d.webp` (1440×900), `<slug>-m.webp` (500×1083) and `<slug>-thumb.webp` (720×450) in `backend/public/images/projects/` and add a row to `ProjectSeeder.php`.

**Fonts:** Plus Jakarta Sans (headings), Inter (body) and Fraunces Italic (accent words) are installed with npm, so no Google Fonts request is made.
None of them has the **₱** sign, so Noto Sans fills it in automatically.

**Social share image:** `frontend/public/images/og-image.jpg` (1200×630, made from `posts/png/01-offer.png`) is what Facebook and Messenger show when someone shares the link.

**Changing links:** edit `frontend/src/lib/site.js` (website) and the `SITE_*` values in `backend/.env` (emails).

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
Set these in your host's **environment variables** settings (for example Render's dashboard), not in files you commit.
Configure the web server to send every route to `index.html` (so `/work/...` and `/admin` work on refresh).
