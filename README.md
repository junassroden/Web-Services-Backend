# JR Web Services

A portfolio and lead-generation website for **JR Web Services**, a small business that builds websites, online stores and custom systems (such as inventory systems) for clients.

Live site: **https://jr-web-services.onrender.com**

## What is this project?

This is the public website of JR Web Services. It does three things:

1. **Shows what the business offers.** Visitors can browse services, packages and prices.
2. **Shows proof of work.** Visitors can look at sample designs (websites, stores and an inventory system called StockWise), each with desktop and mobile screenshots.
3. **Turns visitors into customers.** Visitors can send an inquiry through the contact form or the floating **Chat with us** widget. Every inquiry is saved and emailed to the owner, so no message is lost.

The owner also gets a private **admin area** to manage inquiries and edit package prices without touching any code.

## Features

### For visitors
- Home page with services, pricing, sample work, FAQs and a contact section
- Individual page for each sample project
- Contact form and floating chat widget (both send an inquiry)
- Automatic "we got your message" email reply
- Social share image, so links look good on Facebook and Messenger
- Prices shown in Philippine pesos (₱)

### For the owner (admin area)
- Secure login
- List of all inquiries, with filters (new / contacted / closed) and search
- See where each inquiry came from: contact form or chat widget
- Open an inquiry, reply by email, change its status or delete it
- Edit package names, prices, features and the "Most Popular" label, or hide a package. The website updates right away.

## How it works

The project is split into a website and an API:

```
Visitor's browser                Server                         Owner
┌──────────────────┐   REST   ┌──────────────────┐  email  ┌────────────┐
│  React website   │ <------> │   Laravel API    │ ------> │  Inbox     │
│  (frontend/)     │   JSON   │   (backend/)     │         └────────────┘
└──────────────────┘          └────────┬─────────┘
                                       │
                                  ┌────▼─────┐
                                  │  MySQL   │
                                  └──────────┘
```

**When someone sends an inquiry:**
1. The website sends it to the API.
2. The API checks it (validation, spam honeypot, rate limits).
3. The inquiry is **saved in the database first**, so it is never lost.
4. An email is sent to the owner. The Reply-To is the visitor, so pressing Reply answers them directly.
5. If enabled, the visitor also receives a short confirmation email.

If email sending fails, the error is logged and the inquiry is still available in the admin area.

## Tech stack

| Part | Technology | Folder |
|---|---|---|
| Website | React (Vite), Tailwind CSS v4, React Router | `frontend/` |
| API | Laravel 13 (REST API only), Laravel Sanctum | `backend/` |
| Database | MySQL 8 | database `business_db` |
| Hosting | Render | |

Fonts (Plus Jakarta Sans, Inter, Fraunces Italic) are installed with npm, so the site makes no Google Fonts requests.

## API overview

**Public**

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/api/packages` | Active packages (optional `?category=website\|store\|system\|addon`) |
| GET | `/api/projects` | Published sample projects |
| GET | `/api/projects/{slug}` | One project |
| GET | `/api/faqs` | Active FAQs |
| POST | `/api/inquiries` | Send an inquiry (limited to 5 per minute and 20 per day per IP) |

**Admin (requires a token)**

| Method | Endpoint | Purpose |
|---|---|---|
| POST | `/api/admin/login` | Log in and get a token (5 attempts per minute) |
| GET | `/api/admin/inquiries` | List inquiries (filters: `status`, `source`, `search`, `page`) |
| GET / PATCH / DELETE | `/api/admin/inquiries/{id}` | View, change status, delete |
| GET | `/api/admin/packages` | All packages, including hidden ones |
| PATCH | `/api/admin/packages/{id}` | Edit a package |

## Project structure

```
backend/
  app/Http/Controllers/Api/        public API controllers
  app/Http/Controllers/Api/Admin/  admin API (login, inquiries, packages)
  app/Http/Requests/               validation
  app/Http/Resources/              JSON output
  app/Mail/                        emails to the owner and to the visitor
  config/                          site settings, CORS
  database/migrations/             table definitions
  database/seeders/                starting content (packages, projects, FAQs, admin)
  public/images/projects/          sample design screenshots (WebP)

frontend/
  src/components/sections/         home page sections (Hero, Pricing, Work, Contact, ...)
  src/components/ChatWidget.jsx    floating "Chat with us" widget
  src/components/ui/               logo, icons, price display, animations
  src/pages/                       home, project page, 404, admin pages
  src/lib/site.js                  all public links in one place
  src/lib/api.js                   API client
```

## Data

The database holds packages, projects, FAQs, inquiries and the admin user. Project images are stored as relative paths (for example `images/projects/merienda-box-d.webp`), and the API turns them into full URLs, so nothing in the database changes when the site is deployed.

### Seeding FAQs on Render Free

If Render Shell and Pre-Deploy Commands are unavailable, temporarily add `RUN_FAQ_SEEDER=true` to the backend service's environment and deploy. The Docker entrypoint will run `FaqSeeder` before starting Apache. After confirming `/api/faqs` returns FAQ records, remove `RUN_FAQ_SEEDER` and redeploy. The seeder uses `updateOrCreate` and does not delete records.

To restore the public packages and sample projects the same way, temporarily set `RUN_PACKAGE_SEEDER=true` and `RUN_PROJECT_SEEDER=true` in the backend service's environment and deploy. Check `/api/packages` and `/api/projects`, then remove both variables and redeploy. These seeders upsert rows; `PackageSeeder` restores the default seeded prices.

## Security

- Admin login uses Laravel Sanctum tokens that last 7 days and are kept only for the browser tab.
- The inquiry form has a spam honeypot and per-IP rate limits. Admin login is rate limited too.
- Secrets (database password, mail password, admin password) live in `.env` files, which are **never committed** to the repository.
- Do not put real emails, passwords or API keys in this README or in any committed file.

## Status

Live and in use as the business's public portfolio site.
