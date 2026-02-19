# Ecommerce POS Platform (PHP + AJAX + Tailwind + MySQL)

A modern, modular e-commerce + POS management portal with:
- Complete domain/module map based on requested architecture.
- Admin control center for module visibility and theme management.
- Storefront that consumes backend-managed theme preferences.
- Dark/light switch settings for back-office and storefront.
- AJAX settings persistence using MySQL.

## Stack
- PHP 8+
- MySQL 8+
- Vanilla JavaScript + AJAX (`fetch`)
- Tailwind CSS (CDN)

## Project Structure
Key directories:
- `app/Core`: lightweight framework (router, request, response, view, database)
- `app/Controllers`: admin, storefront, theme API
- `app/Repositories`: persistence layer
- `app/Services`: module catalog and stats
- `public/views`: Tailwind-driven UI (admin + storefront)
- `public/assets/js`: AJAX scripts
- `database/schema.sql`: database schema and seed settings

## Setup
1. Create database and seed settings:
   ```bash
   mysql -u root -p < database/schema.sql
   ```
2. Export environment variables if needed:
   ```bash
   export DB_HOST=127.0.0.1
   export DB_PORT=3306
   export DB_DATABASE=ecommerce_portal
   export DB_USERNAME=root
   export DB_PASSWORD=secret
   export APP_URL=http://localhost:8000
   ```
3. Run built-in server:
   ```bash
   php -S 0.0.0.0:8000 -t public
   ```

## Routes
- `GET /` or `GET /store` → storefront
- `GET /admin` → admin control center
- `POST /api/theme/update` → update theme settings via AJAX

## Theming
From `/admin` you can configure:
- `admin_theme_mode`: light/dark
- `store_theme_mode`: light/dark
- `store_primary_color`: color picker
- `store_accent_color`: color picker

These values persist in MySQL and drive frontend rendering.
