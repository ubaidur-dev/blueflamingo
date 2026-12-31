# Blue Flamingo

A CMS-driven marketing site for a web design and AI agency, where home, showcase, service detail, articles and contact pages are all assembled from database-driven page sections, so an admin can change copy, images and layout without touching code. Built around a cart-based checkout with Stripe-backed service subscriptions.

## What it does

- **Marketing pages** — home, showcase (client work), service detail pages, FAQs, privacy policy and terms, each rendered from CMS page sections rather than hardcoded Blade markup.
- **Portfolio / case studies** — dedicated pages per client (GLP, Volaris Group, SurePay, IPSX, Sky Service, DRK Lighting, CloudX, Beutel Goodman and others).
- **News & Insights blog** — posts with category and tag filtering, plus an admin CMS builder to write and publish them.
- **Services & subscriptions** — each service has monthly, quarterly and yearly packages synced to Stripe products and prices; checkout collects billing details and walks through to a confirmed order.
- **Accounts** — registration and login, a guest "Track Your Order" lookup by email, and a "My Orders" dashboard showing each subscription's plan, billing cycle and live Stripe status.
- **Contact** — a form that routes each enquiry by the service the visitor is interested in, plus newsletter signup.
- **Admin panel** — role and permission gated (Spatie Permission), covering services, subscriptions and payment logs, blog categories/tags/posts, CMS page sections, contact submissions, users and roles, activity logs, dashboard insight recommendations, and bulk data import/export jobs with their own progress log.

## Tech Stack

- **Backend:** PHP 8.2, Laravel 12, Blade
- **Billing:** Stripe (`stripe/stripe-php`), cart handling via `darryldecode/cart`
- **Permissions & media:** `spatie/laravel-permission`, `spatie/laravel-medialibrary`
- **Auth:** Laravel Sanctum
- **Data import/export:** `maatwebsite/excel`
- **Database:** MySQL

## Running it locally

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set your database and Stripe credentials in `.env`, then:

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

## Project structure

- `app/Http/Controllers/Front/` — public-facing marketing site, checkout and orders
- `app/Http/Controllers/Admin/` — admin panel: CMS, services, blog, users, roles, data management
- `resources/views/front/` — marketing site templates
- `resources/views/admin/` — admin panel templates
- `resources/views/ecommerce/` — checkout and subscription package views
- `database/migrations/`, `database/seeders/` — schema and seed data, including the CMS page sections and legal pages

## Status

Client project for a web design and AI agency, currently in progress.
