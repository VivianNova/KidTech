# KidTech Academy

KidTech Academy is a playful PHP/MySQL web application for managing kid-friendly STEM programs. It includes public pages for prospective learners, secure areas for students to contact tutors, and an admin dashboard for managing courses, materials, and messages.

---

## Table of Contents

1. [Tech Stack](#tech-stack)  
2. [Project Structure](#project-structure)  
3. [Prerequisites](#prerequisites)  
4. [Setup & Installation](#setup--installation)  
5. [Environment Configuration](#environment-configuration)  
6. [Common Tasks](#common-tasks)  
7. [Running the App](#running-the-app)  
8. [Testing & QA](#testing--qa)  
9. [Contributing](#contributing)

---

## Tech Stack

- **Backend:** PHP 8+, MySQL (via `mysqli`)  
- **Frontend:** HTML5, CSS3 (`assets/css/styles.css`),  
- **Server:** Apache (LAMP stack)  
- **Assets:** Inline SVG icons, Google Fonts (Baloo 2)

---

## Project Structure

```
/KidTech
├── admin/                # Admin-only pages & sidebar partial
├── assets/
│   ├── css/styles.css    # Global theme & layout styles
│   ├── js/main.js        # Navigation toggle script
│   └── images/           # Hero and misc images
├── partials/
│   ├── header.php        # Shared nav + hero background layer
│   └── footer.php        # Shared footer (inline styles + scripts)
├── db_connect.php        # Database connection helper
├── db_setup.php          # Schema/bootstrap script
├── index.php             # Landing page
├── contact_tutor.php     # Authenticated student contact form
├── enroll_materials.php  # Student materials page
├── register.php / login.php / logout.php
├── view_*                # Student dashboards & listings
└── README.md
```

---

## Prerequisites

1. **PHP** 8.0+ with `mysqli` extension enabled  
2. **MySQL** 5.7+ (or compatible MariaDB)  
3. **Composer** (optional, not currently used but helpful for future deps)  
4. **Node.js** (optional, only if you plan to extend tooling)  
5. Apache or PHP’s built-in dev server

---

## Setup & Installation

1. **Clone the repo**
   ```bash
   git clone https://github.com/VivianNova/KidTech.git
   cd KidTech
   ```

2. **Create the database**
   ```sql
   CREATE DATABASE kidtech DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Configure credentials**  
   Copy `db_connect.php` (or create `db_config.php` if preferred) with your host, username, password, and database name. Example:
   ```php
   function db_connect() {
       $conn = new mysqli('localhost', 'kidtech_user', 'strong_password', 'kidtech');
       if ($conn->connect_error) {
           die('Connection failed: ' . $conn->connect_error);
       }
       return $conn;
   }
   ```

4. **Initialize tables**  
   Run `db_setup.php` in the browser or via CLI to create required tables (students, courses, materials, messages, etc.).

---

## Environment Configuration

| Variable        | Description                           | Default        |
|-----------------|---------------------------------------|----------------|
| `DB_HOST`       | Database host                         | `localhost`    |
| `DB_USER`       | Database username                     | `root`         |
| `DB_PASSWORD`   | Database password                     | *(blank)*      |
| `DB_NAME`       | Database name                         | `kidtech`      |
| `APP_BASE_URL`  | Base path (e.g. `/KidTech/`)          | `/KidTech/`    |

Use environment variables or a config file to override these when deploying.

---

## Common Tasks

### Create an Admin User
1. Insert directly into the admins table or extend `db_setup.php` with a seed script.
2. Passwords should be hashed using `password_hash()` before insert.

### Update Theme / Branding
- Global colors, gradients, and layout adjustments live in `assets/css/styles.css`.
- The footer has inline styles (in `partials/footer.php`) so updates there should also mirror global CSS if you need consistency.

### Add New Pages
1. Create a PHP file in the root or `admin/`.
2. Include shared header/footer using `include __DIR__ . '/partials/header.php';`.
3. Register new navigation links in `partials/header.php`.

---

## Running the App

### Option 1: Apache (recommended)
1. Place the project under your Apache document root (e.g. `/opt/lampp/htdocs/KidTech`).
2. Ensure the virtual host (or default host) points to the `KidTech` directory.
3. Visit `http://localhost/KidTech/`.

### Option 2: PHP Built-in Server
```bash
php -S localhost:8000 -t /path/to/KidTech
```
> If you serve from the repo root, update asset links (or use relative URLs) to avoid 404s.

---

## Testing & QA

Manual smoke checks:

1. **Public Landing** (`index.php`)  
   - Ensure hero content and CTA display correctly.
2. **Auth Flow**  
   - Register, login, and logout with a student account.
3. **Contact Tutor**  
   - Logged-in student should submit a message; check DB entry.
4. **Admin Dashboard** (`/admin/dashboard.php`)  
   - Validate admin login (session) and CRUD operations.
5. **Responsive Layout**  
   - Resize to mobile widths to confirm nav toggle & footer layout.

Automated tests are not provided yet—consider adding PHPUnit or Cypress for regression coverage.

---

## Contributing

1. Fork the repo and create a feature branch: `git checkout -b feat/new-module`.
2. Make changes with clear commit messages.
3. Run linting/tools if you add any in future.
4. Submit a PR with screenshots for UI updates and clear testing notes.

For questions or collaboration requests, reach out to `hello@kidtech.co.ke`.

---

Happy building! 🎈

