# BiblioTech — Media Library Management System

BiblioTech is a library-management web application built with PHP 8.3, PDO, MySQL 8.4, Docker Compose, and vanilla JavaScript ES modules. It provides a browser-based interface for managing books, members, categories, and loans.

## Features

- **Books:** database-backed create, read, update, and delete operations.
- **Members:** database-backed create, read, update, and delete operations.
- **Loans:** create loans, record returns, list loan history, and delete loan records.
- **Availability checks:** prevent borrowing when all copies of a book are already on loan.
- **Categories:** assign multiple existing categories to a book.
- **Dashboard:** view library collections and summary information loaded from MySQL.
- **Authentication:** librarian login, PHP sessions, protected pages and API routes, and logout.
- **Request protection:** PDO prepared statements, server-side validation, and CSRF checks for data-changing API requests.

## Technology stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.3, PDO |
| Database | MySQL 8.4 |
| Frontend | HTML, CSS, vanilla JavaScript ES modules |
| UI | Bootstrap, Volt dashboard styles |
| Environment | Docker, Docker Compose, phpMyAdmin |

## Requirements

- Docker Desktop with Docker Compose
- Git

## Run locally

Run the following commands from the repository root.

### 1. Configure environment variables

Create a `.env` file:

```env
DB_NAME=bibliotech
DB_USER=app_user
DB_PASSWORD=change_this_password
DB_ROOT_PASSWORD=change_root_password
```

Use your own local database passwords. Do not commit the `.env` file.

### 2. Build and start the containers

```powershell
docker compose up -d --build
```

### 3. Create the database schema

Run this in PowerShell:

```powershell
Get-Content -Raw .\database.sql | docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"'
```

### 4. Load the demonstration data and demo account

```powershell
Get-Content -Raw .\bibliotech-seed.sql | docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"'
```

The seed file inserts sample books, members, categories, loan records, and the demo librarian account. It is safe to run more than once for the sample data. The demo librarian row is updated to the documented demo password when the seed file is run again.

### 5. Open the application

| Service | URL |
|---|---|
| BiblioTech | http://localhost:8080 |
| Login | http://localhost:8080/login.php |
| phpMyAdmin | http://localhost:8081 |

## Demo login

Use this account after importing `database.sql` and `bibliotech-seed.sql`:

| Field | Demo value |
|---|---|
| Email | `admin@bibliotech.test` |
| Password | `BiblioTechDemo2026!` |
| Role | Librarian |

This is a local demonstration account, not a production credential. Change or remove it before deploying the application publicly. The password is stored in the database as a PHP password hash, not as plain text.

## API endpoints

All API endpoints require an authenticated session. `POST`, `PUT`, and `DELETE` requests also require the session CSRF token in the `X-CSRF-Token` header.

| Endpoint | Methods | Purpose |
|---|---|---|
| `/backend/public/api/books.php` | GET, POST, PUT, DELETE | Read and manage books |
| `/backend/public/api/member.php` | GET, POST, PUT, DELETE | Read and manage members |
| `/backend/public/api/loans.php` | GET, POST, PUT, DELETE | Read loans, create loans, record returns, and delete loans |
| `/backend/public/api/library.php` | GET | Load the library data used by the dashboard and frontend |

## Authentication and security

- `login.php` looks up the librarian by email and validates the password with `password_verify()`.
- `auth.php` centralizes session startup and the page/API authentication guards.
- The session ID is regenerated after a successful login.
- `logout.php` ends the session through a CSRF-protected POST request.
- Mutating API requests require a valid CSRF token.
- Database operations use PDO prepared statements; loan creation also uses a database transaction and row locks when checking member and book availability.

## Project structure

```text
backend/
  app/
    Core/Database.php
    Models/
      Book.php
      Member.php
    Repositories/
      BookRepository.php
      MemberRepository.php
      LibraryRepository.php
  config/database.php
  public/api/
    books.php
    member.php
    loans.php
    library.php
  bootstrap.php
frontend/
  index.php
  assets/
    css/
    img/
    js/
      common/
      controllers/
      core/
      pages/
      services/
      store/
    vendor/bootstrap/
  docs/architecture.md
database.sql
bibliotech-seed.sql
compose.yml
Dockerfile
login.php
logout.php
auth.php
index.php
style.css
docs/manual-test-log.md
```

## Architecture overview

**Backend:** `backend/bootstrap.php` registers the `App\\` autoloader and creates the PDO connection. Book and Member models represent their respective entities. Repositories encapsulate SQL operations for Books, Members, and library summary data. The API scripts validate requests, call the appropriate persistence logic, and return JSON.

**Frontend:** the JavaScript application is organized into a core application/router, page modules, controllers, API services, shared components/utilities, and a central library store. The frontend communicates with the PHP API rather than directly accessing MySQL.

More detail is available in [`frontend/docs/architecture.md`](frontend/docs/architecture.md).

## Current scope and known limitations

- The current implementation manages **books**. DVD-specific data (such as duration), a DVD model, and a separate 7-day DVD loan rule are not implemented in the current `main` branch.
- The current loan API applies a standard **14-calendar-day** loan period to books.
- Books can be assigned multiple existing categories. The Categories screen's add/remove interaction is a local preview; category create/update/delete API operations are not implemented.
- The Loans API, authentication/session guards, CSRF handling, and multi-category selection are implemented, but their full manual runtime verification is still pending.

## Verification

See [`docs/manual-test-log.md`](docs/manual-test-log.md) for the recorded test results. The log records successful Docker/MySQL startup and Books and Members API checks. It also clearly identifies the flows that still need browser or runtime testing.

## Stop the containers

```powershell
docker compose down
```

To remove the local database volume as well (this permanently deletes the local MySQL data):

```powershell
docker compose down -v
```

---

Built as a PHP, MySQL, Docker, and JavaScript media-library project.