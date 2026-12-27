# BiblioTech — Media Library

A library-management web application built with PHP 8.3, PDO, MySQL 8.4, Docker Compose, and vanilla JavaScript modules.

## Current functionality

- Read books, members, categories, and loans from MySQL.
- Manage books with database-backed Create, Read, Update, and Delete operations.
- Manage members with database-backed Create, Read, Update, and Delete operations.
- Search the books and members tables.
- Use prepared PDO statements and server-side input validation for the Books and Members APIs.
- Display member and loan relationships using the existing relational schema.

## Requirements

- Docker Desktop with Docker Compose.
- Git.

## Setup

1. Create a `.env` file in the repository root:

   ```env
   DB_NAME=bibliotech
   DB_USER=app_user
   DB_PASSWORD=change_this_password
   DB_ROOT_PASSWORD=change_root_password
   ```

2. Start the containers:

   ```powershell
   docker compose up -d --build
   ```

3. Import the database schema once:

   ```powershell
   Get-Content -Raw .\database.sql | docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"'
   ```

   Do not re-import the schema into a database containing data you need to keep. The script uses `CREATE TABLE IF NOT EXISTS`.

4. Open the application:

   - Application: http://localhost:8080
   - Login form: http://localhost:8080/login.php
   - phpMyAdmin: http://localhost:8081

## Create a login account

Generate a password hash inside the PHP container:

```powershell
docker compose exec app php -r "echo password_hash('ChooseYourPassword', PASSWORD_DEFAULT), PHP_EOL;"
```

Insert the generated hash into the `users` table using phpMyAdmin or the MySQL client:

```sql
INSERT INTO users (full_name, email, password_hash, role)
VALUES ('Library Manager', 'manager@example.com', 'PASTE_GENERATED_HASH_HERE', 'manager');
```

Use the email and password you selected to sign in.

## Project structure

```text
backend/
  app/
    Core/Database.php
    Models/
    Repositories/
  config/database.php
  public/api/
  bootstrap.php
frontend/
  assets/
    js/
      common/
      controllers/
      core/
      pages/
      services/
      store/
  index.html
database.sql
compose.yml
Dockerfile
login.php
index.php
```

## Backend request flow

- `backend/bootstrap.php` loads the autoloader and returns the PDO connection.
- `backend/app/Core/Database.php` creates the MySQL connection with exception mode and native prepared statements.
- Models represent the database entities.
- Repositories contain prepared SQL statements.
- API files validate requests, call repositories, and return JSON responses.

## API endpoints

| Endpoint | Methods |
|---|---|
| `/backend/public/api/books.php` | GET, POST, PUT, DELETE |
| `/backend/public/api/member.php` | GET, POST, PUT, DELETE |
| `/backend/public/api/library.php` | GET |

## Verification

Check PHP syntax inside the application container:

```powershell
docker compose exec app php -l backend/app/Repositories/MemberRepository.php
docker compose exec app php -l backend/public/api/member.php
```

Manual API test outcomes are recorded in [docs/manual-test-log.md](docs/manual-test-log.md).

## Remaining brief requirements

The current UI still performs loan creation/return and category changes in browser memory rather than persisting those writes to MySQL. The login form verifies database credentials, but logout and full session protection of the application/API routes still need to be completed. These are not marked as completed in the manual test log.
