# Stop, get & furnish: Furniture Store with Laravel and Tailwind CSS

A furniture e-commerce storefront built with **Laravel 11**, **Blade** and **Tailwind CSS**. It is the full-stack version of the [static furniture website](https://github.com/Sadia-Sultana-Tithi/Furniture-E-commerce-Website-tailwindcss). Products now live in a database and pages are rendered by controllers and Blade templates.

## Features

- **Home page**: hero with an interactive category picker, editorial banners, *new arrivals*, a *featured product* and *on sale* products, all loaded from the database
- **Shop** (`/shop`): category filter (chairs, tables, sofas, beds, desks) and product search (`?q=`)
- **Product pages** (`/products/{slug}`): large image, regular and sale price, basket and buy buttons, and related products from the same category
- **About** page and a newsletter sign-up form
- Responsive layout (Tailwind `sm:`, `md:` and `lg:` breakpoints) with a shared Blade layout and a reusable product-card partial
- Feature tests for every page, using an in-memory SQLite database

## Architecture

| Layer | Files |
|---|---|
| Routes | `routes/web.php`: `/`, `/shop`, `/products/{product:slug}`, `/about` |
| Controllers | `HomeController` (single-action), `ProductController` (`index` with validated filters, `show` with route-model binding) |
| Model | `Product` (slug route key, `onSale()` scope, `currentPrice()` helper) |
| Database | `create_products_table` migration, `ProductFactory`, `ProductSeeder` (9 catalogue items) |
| Views | `layouts/app`, `partials/product-card`, `home`, `products/index`, `products/show`, `about` |
| Front end | Tailwind CSS (custom `brand` colour) and a small JavaScript module, both bundled with Vite |
| Tests | `tests/Feature/StorefrontTest.php` |

## Getting started

Requirements: PHP 8.2+, Composer and Node.js 18+.

```bash
git clone https://github.com/IsrakaJahir/Furniture-E-commerce-Website-tailwindcss-with-Laravel.git
cd Furniture-E-commerce-Website-tailwindcss-with-Laravel

composer install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite      # SQLite is the default database
php artisan migrate --seed          # creates the products table and loads the catalogue

npm install
npm run build                       # or: npm run dev  (hot reload)

php artisan serve                   # http://localhost:8000
```

To use MySQL instead, set `DB_CONNECTION=mysql` and the `DB_*` values in `.env`.

### Tests

```bash
php artisan test
```

The tests cover the home page sections, the category filter, search, sale prices on product pages, the 404 page for unknown products and the redirect from the old `/index` URL.

## Team

Developed by [Israka Jahir](https://github.com/IsrakaJahir) and [Sadia Sultana](https://github.com/Sadia-Sultana-Tithi).
