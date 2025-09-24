# Furnicom — PHP + Tailwind Furniture E-commerce Demo

A minimal but production-minded e-commerce example built with vanilla PHP, Tailwind CSS (minimal compiled), ES6 modules, and MySQL. It demonstrates:

- Secure authentication (bcrypt)
- CSRF tokens for forms
- Prepared statements for all DB queries
- Simple MVC-like separation (controllers/models/core)
- AJAX shopping cart with real-time updates
- Checkout skeleton with Stripe integration hooks
- Admin panel (role based)
- Database schema and installer

> This repository is a starting point — please follow security hardening for production (HTTPS terminated at reverse proxy, secure environment storage, CSP headers, etc.).

## Quick setup

1. **Install PHP & MySQL**
   - PHP 8.0+ recommended, with PDO MySQL extension.
   - MySQL 5.7+ or MariaDB.

2. **Clone repo**
   ```bash
   git clone YOUR_REPO.git
   cd YOUR_REPO

3.  **Configure database**

    Edit config/database.php or set environment variables and update the file to read them.

    Create an empty DB user with proper permissions or use local root for dev.

4.  **Run installer**

    php app/install.php


    This will create the database, tables, and seed an admin admin@example.com / ChangeMe123!.

5.  **Webserver**

    Point your webserver document root to public/.

    Ensure .htaccess support (Apache) or configure equivalent rules for Nginx.

6.  **Stripe**

    Replace the placeholder in public/checkout.php with proper Stripe server-side code.

    For production use environment variables: STRIPE_SECRET, STRIPE_PUBLISHABLE.
    
7.  **Tailwind**

        The repo includes a minimal public/assets/tailwind.css. For a complete Tailwind build:

        Create tailwind.config.js with custom color:

        module.exports = {
        content: ['./public/**/*.php','./app/**/*.php'],
        theme: {
            extend: {
            colors: {
                furniture: '#c4b5a1',
            },
            },
        },
        plugins: [],
        };


        Build with npx tailwindcss -i ./input.css -o ./public/assets/tailwind.css --minify
        
8. **Permissions**

        Secure file permissions; do not keep writable files under the web root in production.

        Security & production checklist

        Disable display_errors in php.ini.

        Use HTTPS and secure cookies (session.cookie_secure=1) behind proxy.

        Store secrets (DB, Stripe) in environment variables, not in repo.

        Use an application firewall and rate-limiting.

        Use Content Security Policy (CSP).

        Run static analysis and security scans.

        File map

        public/ — web root (index, assets, AJAX endpoints)

        app/ — controllers, models, core, installer, DB schema

        config/ — DB config

        admin/ — simple admin dashboard skeleton

