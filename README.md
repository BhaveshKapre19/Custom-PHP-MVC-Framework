# MTB — My Technical Blog (Custom PHP MVC Framework)

A lightweight, custom PHP MVC blog application built with a zero-framework-dependency Model-View-Controller architecture, MySQL (PDO), and Bootstrap 4.

---

## Features

- **Custom MVC Core**: Front controller (`public/index.php`) + URL router (`app/libraries/Core.php`) + base `Controller` and PDO `Database` wrapper.
- **Blog Management**: Create, edit, publish/draft, search, and delete technical articles with categories, tags, and header images.
- **User & Author Profiles**: Registration, login, profile editing, avatar uploads, and role/status support (`admin`, `author`, `subscriber`).
- **Database Schema & Seed Data**: Ready-to-import MySQL schema (`database_schema.sql`), sample dataset (`dummy_data.sql`), and verification script (`verify_database.sql`).
- **AI Agent Tooling**: Includes `AGENTS.md`, `EXAMPLES.md`, and `.agents/skills/` for structured, minimal, verification-driven development.

---

## Project Structure

```text
mvcfm/
├── .agents/                 # Local agent skills (Karpathy, Ponytail, etc.)
├── app/
│   ├── config/
│   │   └── config.php       # DB credentials, APPROOT, URLROOT, SITENAME
│   ├── controllers/         # Home, Posts, Users, Admin
│   ├── helpers/             # session_helper.php, url_helper.php, FileUploader.php
│   ├── libraries/           # Core.php (router), Controller.php, Database.php
│   ├── models/              # Post, User, Category, Comment, Subscriber
│   └── views/               # Public & Admin PHP templates
├── public/
│   ├── css/                 # Bootstrap & custom stylesheets
│   ├── js/                  # Frontend scripts
│   ├── .htaccess            # URL rewriting to public/index.php
│   └── index.php            # Application entry point
├── AGENTS.md                # Workspace coding & verification guidelines
├── EXAMPLES.md              # Coding examples & anti-patterns reference
├── QUICK_ACCESS.md          # Quick URLs and test checklist
├── URL_REFERENCE.md         # Full URL pattern reference
├── database_schema.sql      # MySQL schema (users, categorie, post, comments, subscribers)
├── dummy_data.sql           # Sample users, categories, posts, comments, subscribers
└── verify_database.sql      # SQL verification queries
```

---

## Prerequisites

- **PHP** 8.0+ (tested on PHP 8.3.12 CLI) with `pdo_mysql` enabled
- **MySQL** 5.7+ / 8.0+
- **Apache** with `mod_rewrite` (e.g., Laragon, XAMPP, WAMP) or PHP built-in server

---

## Setup & Installation

### 1. Clone the Repository

```bash
git clone https://github.com/BhaveshKapre19/Custom-PHP-MVC-Framework.git
cd Custom-PHP-MVC-Framework
```

### 2. Configure the Database

1. Create a MySQL database named `mvc` (collation `utf8mb4_unicode_ci`).
2. Import the schema and sample data:
   ```bash
   mysql -u root -p mvc < database_schema.sql
   mysql -u root -p mvc < dummy_data.sql
   ```
3. *(Optional)* Verify the import using `verify_database.sql`.

### 3. Configure Environment Paths

Edit `app/config/config.php` to match your local database and URL:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mvc');
define('URLROOT', 'http://localhost/mvc/MVC');
```

If using Apache in a subdirectory, update `RewriteBase` in `public/.htaccess` to match your public path.

---

## Sample Accounts (`dummy_data.sql`)

All seeded accounts use the password `password123`:

| Email | Role |
|---|---|
| `admin@mtb.com` | Admin |
| `john.doe@mtb.com` | Author |
| `jane.smith@mtb.com` | Author |
| `mike.johnson@mtb.com` | Author |
| `sarah.williams@mtb.com` | Author |

---

## URL Routing Pattern

Requests are routed via `public/index.php` using:

```text
/<controller>/<method>/<params...>
```

| Route | Description |
|---|---|
| `/` or `/home/index` | Homepage (latest posts & authors) |
| `/posts` | All posts |
| `/posts/viewpost/{id}` | Single post view |
| `/posts/categorie/{name}` | Posts filtered by category |
| `/posts/Author/{id}` | Posts filtered by author |
| `/users/login` | User login |
| `/users/register` | User registration |
| `/admin` | Admin dashboard (login required) |

See [QUICK_ACCESS.md](QUICK_ACCESS.md) and [URL_REFERENCE.md](URL_REFERENCE.md) for the full route reference.

---

## License

This project is open source and available for learning and customization.
