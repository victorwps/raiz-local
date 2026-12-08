# Raiz Local — E-Commerce Catalog & Admin Management System

A full-stack web application built with **PHP, MySQL, HTML5, CSS3, and JavaScript** designed for artisanal and local producers. The platform combines a responsive public storefront with dynamic database filtering, customer inquiry tracking, and a session-protected administrative CRUD dashboard.

## Screenshots

### Storefront & Dynamic Catalog
![Home Page](docs/screenshots/home.png)
![Catalog Filtering](docs/screenshots/catalogo.png)

### Product Detail View
![Product Details](docs/screenshots/produto.png)

### Administrative CRUD Dashboard
![Admin Create Form](docs/screenshots/admin1.png)
![Admin Product Management](docs/screenshots/admin2.png)

## Core Features

### Public Storefront
- **Featured Products & Brand Pages (`index.html`, `sobre.html`):** Responsive grid layout built with CSS Grid and Flexbox across desktop, tablet, and mobile breakpoints.
- **Dynamic Catalog & Multi-Criteria Filtering (`catalogo.php`):** Real-time MySQL search (`LIKE`) by product name combined with minimum and maximum price range filters, preserving active query parameters across searches.
- **Product Detail Views (`produto.php`):** Dynamic item pages displaying category, pricing, description, and graceful fallback handling for invalid IDs.
- **Database-Backed Contact Form (`contato.php`):** Server-side input validation (required fields, email verification, minimum message length) with persistence to the `mensagens` table.

### Administrative Panel & Security
- **Session-Based Authentication (`login.php`, `logout.php`):** Secure login flow using `password_verify()` and `session_regenerate_id(true)` to prevent session fixation.
- **Full Product CRUD (`admin.php`):** Authenticated dashboard allowing administrators to create, edit, and delete catalog items (name, category, price, discount percentage, image path, and description).
- **Security Hardening:** All database queries handling user input use parameterized `mysqli` prepared statements (`mysqli_prepare` / `mysqli_stmt_bind_param`) to prevent SQL injection, paired with `htmlspecialchars()` output escaping to mitigate XSS.

## Tech Stack
- **Backend:** PHP 8+ (Procedural `mysqli`), Session Authentication
- **Database:** MySQL (`utf8mb4` schema: `produtos`, `usuarios`, `mensagens`)
- **Frontend:** Semantic HTML5, Responsive CSS3 (Grid & Flexbox), Vanilla JavaScript
- **Environment:** Linux, Apache/XAMPP, Git

## Local Installation & Demo Access

1. **Clone the repository**

2. **Set up the MySQL database:**
   Import `banco.sql` into your MySQL server (via phpMyAdmin or CLI) to create the `raiz_local` database, tables, sample products, and default admin account.

3. **Configure database credentials:**
   cp config.example.php config.php

   Edit `config.php` with your local `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME`.

4. **Run locally:**
   Serve the folder via Apache (XAMPP/LAMP) or PHP's built-in server

   php -S localhost:8000


5. **Admin Panel Demo Credentials:**
   - **Email:** `admin@raizlocal.com`
   - **Password:** `123456`