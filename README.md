# BiblioTech — PHP, MySQL and Docker CRUD

A small library-management application built with **PHP 8.3**, **PDO**, **MySQL 8.4**, and **Docker Compose**.

The application currently lets you manage authors (create, read, update, and delete) and books (create and read). It also includes a phpMyAdmin service for viewing the MySQL database.

## Features

- Add, edit, list, and delete authors.
- Add books and list books with their author names.
- Validate the main book form fields before inserting a book.
- Use PDO prepared statements for database queries.
- Run PHP, MySQL, and phpMyAdmin as Docker Compose services.
- Keep MySQL data in a named Docker volume so it survives normal container restarts.

> **Current scope:** Book editing and book deletion are not implemented yet. There is JavaScript in `index.php` prepared for those modals, but the corresponding HTML elements, buttons, and PHP POST handlers are missing.

## Project structure

```text
php-mysql-docker-crud/
├── Dockerfile       # Builds the PHP application image
├── compose.yml      # Starts PHP, MySQL, and phpMyAdmin
├── config.php       # Reads database settings and creates the PDO connection
├── crud.php         # Contains the database functions
├── database.sql     # Creates the authors and books tables
├── index.php        # Handles requests and renders the application
├── style.css        # Application styles
├── test.php         # Simple database connection test
└── .env             # Your local database settings (create this file)
```

## Requirements

- Docker Desktop with Docker Compose, or Docker Engine with the Compose plugin.
- A terminal (PowerShell, Windows Terminal, Git Bash, or a Linux/macOS terminal).

You do **not** need to install PHP or MySQL directly on your computer. Docker runs them in containers.

## 1. Configure environment variables

Create a file named `.env` in the project root, next to `compose.yml`:

```env
DB_NAME=bibliotech
DB_USER=app_user
DB_PASSWORD=local_db_password
DB_ROOT_PASSWORD=local_root_password
```

These are example values for local development. You may choose different passwords, but keep the same variable names. Do not commit your real `.env` file. The repository's `.gitignore` already ignores `.env`.

Docker Compose reads these values and passes them to the application and MySQL containers:

| Variable | Purpose |
|---|---|
| `DB_NAME` | Database name created by the MySQL image. |
| `DB_USER` | Application's MySQL user. |
| `DB_PASSWORD` | Password for the application user. |
| `DB_ROOT_PASSWORD` | Password for the MySQL root account. |

## 2. Start the containers

Run this command from the project directory:

```bash
docker compose up --build -d
```

What it does:

- `up` creates and starts the services.
- `--build` builds the PHP image from the `Dockerfile`.
- `-d` runs the containers in the background.

Check their status:

```bash
docker compose ps
```

View application logs:

```bash
docker compose logs -f app
```

## 3. Create the database tables

**Important:** MySQL creates the database from `DB_NAME`, but this Compose configuration does not automatically execute `database.sql`. Import the schema once after the MySQL container becomes healthy.

Using **Git Bash, WSL, Linux, or macOS**:

```bash
docker compose exec -T db sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < database.sql
```

Using **PowerShell**:

```powershell
Get-Content -Raw .\database.sql | docker compose exec -T db sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"'
```

The SQL creates two tables:

- `authors`: each author has an auto-incrementing ID and a required name.
- `books`: each book has an ISBN, title, author ID, optional publication year, total copies, and available copies.

The `books.author_id` foreign key references `authors.id`.

- `ON DELETE RESTRICT` prevents deleting an author who still has books.
- `ON UPDATE CASCADE` updates the related `books.author_id` values if an author's ID changes.
- `isbn` is `UNIQUE`, so the same ISBN cannot be inserted twice.

The database uses the named volume `mysql_data`. The data remains when you stop and recreate containers normally.

## 4. Open the application

| Service | Address | Purpose |
|---|---|---|
| BiblioTech | http://localhost:8080 | PHP application |
| phpMyAdmin | http://localhost:8081 | Browse and manage the MySQL database |

For phpMyAdmin, use the database user and password from `.env` (`DB_USER` and `DB_PASSWORD`). You can also use the MySQL `root` account with `DB_ROOT_PASSWORD`.

The PHP container connects to MySQL using hostname `db`, not `localhost`. Inside Docker Compose, `db` is the service name and Docker provides its network address.

## How the application works

A normal request follows this path:

1. The browser requests `index.php`.
2. `index.php` loads `config.php`, which creates the PDO database connection.
3. `index.php` loads `crud.php`, which defines the database functions.
4. For a POST request, `index.php` checks the hidden `action` field and validates the submitted values.
5. It calls the matching function in `crud.php`.
6. After a successful change, it redirects the browser to `index.php` using the Post/Redirect/Get pattern.
7. For the page display, it calls `getAllAuthor()` and `getBooksList()` and renders the returned rows as HTML.

## PHP files and functions

### `config.php` — database connection

This file reads the database settings from environment variables and creates the shared `$pdo` object.

**`getenv()`** reads a value provided to the container by Docker Compose:

```php
$host = getenv('DB_HOST');
```

For this project, `DB_HOST` is set to `db`, `DB_PORT` to `3306`, and the other values come from `.env`.

**`define()`** creates constants such as `DB_HOST` and `DB_NAME`:

```php
define('DB_NAME', getenv('DB_NAME'));
```

**`new PDO()`** opens the database connection:

```php
$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);
```

- The DSN tells PDO which database driver, host, port, database, and character set to use.
- `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` makes database errors throw a `PDOException`.
- `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` makes fetched rows associative arrays by default.

**`$pdo->query('SELECT 1')`** runs a small query to check that the connection can execute SQL.

**`catch (PDOException $e)`** catches a connection/query error. **`die()`** stops the PHP request and prints the error message. This is useful while learning locally; a production application should log the detailed error instead of showing it to visitors.

### `crud.php` — database functions

All functions receive the PDO connection as their first argument. This keeps the connection in one place and lets the functions reuse it.

#### 1. `getAllAuthor(PDO $pdo)`

Gets every row from the `authors` table and returns an array of associative arrays.

```php
$authors = getAllAuthor($pdo);

foreach ($authors as $author) {
    echo $author['name'];
}
```

The SQL is `SELECT * FROM authors`. `fetchAll(PDO::FETCH_ASSOC)` collects all returned rows.

#### 2. `insertAuthor(PDO $pdo, string $author): int`

Inserts one author and returns the new author's ID.

```php
$newId = insertAuthor($pdo, 'Naguib Mahfouz');
```

The query uses a named placeholder (`:author`). `prepare()` prepares the SQL, and `execute()` supplies the value separately:

```php
$stmt = $pdo->prepare(
    'INSERT INTO authors (name) VALUES (:author)'
);
$stmt->execute(['author' => $author]);
```

`$pdo->lastInsertId()` returns the ID generated by the database. The code casts it to `int` before returning it.

#### 3. `updateAuthor(PDO $pdo, int $id, string $name): int`

Changes an author's name using the author's ID. It returns the number of affected rows.

```php
$affectedRows = updateAuthor($pdo, 3, 'Updated Author Name');
```

`rowCount()` is cast to an integer. A result of `1` means one row was changed; `0` means no row was changed (for example, the ID did not exist or the value was already the same, depending on the database configuration).

#### 4. `deleteAuthor(PDO $pdo, int $id): int`

Deletes an author by ID and returns the number of affected rows.

```php
$deletedRows = deleteAuthor($pdo, 3);
```

If that author still has books, the foreign-key rule `ON DELETE RESTRICT` prevents the deletion. MySQL reports an error, PDO throws a `PDOException`, and `index.php` catches it and redirects with `status=author_has_books`.

#### 5. `getBooksList(PDO $pdo): array`

Gets books together with their authors' names.

```php
$books = getBooksList($pdo);

foreach ($books as $book) {
    echo $book['title'] . ' — ' . $book['author_name'];
}
```

The query uses an `INNER JOIN`:

```sql
FROM books b
INNER JOIN authors a ON b.author_id = a.id
```

- `b` and `a` are table aliases: shorter names for `books` and `authors`.
- The join matches each book's `author_id` with the author's `id`.
- `a.name AS author_name` gives the author name a clear key in the returned PHP array.
- `ORDER BY b.id DESC` shows newer book records first (based on their IDs).

#### 6. `insertBook(PDO $pdo, string $isbn, string $title, int $authorId, ?int $year, int $totalCopies, int $availableCopies): int`

Inserts a book and returns its new ID.

```php
$newBookId = insertBook(
    $pdo,
    '9780132350884',
    'Clean Code',
    1,
    2008,
    5,
    3
);
```

The `?int $year` type means the year can be an integer or `null` when the year is not provided. The function uses placeholders for all inserted values and returns `$pdo->lastInsertId()` as an integer.

### Useful PDO methods used by the project

| Method / constant | Simple meaning |
|---|---|
| `$pdo->prepare($sql)` | Prepares an SQL statement with placeholders. |
| `$stmt->execute($values)` | Executes the prepared statement with its values. |
| `$stmt->fetchAll(PDO::FETCH_ASSOC)` | Returns all rows as associative arrays. |
| `$pdo->lastInsertId()` | Gets the ID generated by the last insert on this connection. |
| `$stmt->rowCount()` | Returns the number of affected rows for an update or delete. |
| `$pdo->query($sql)` | Runs a query directly; here it is used only for `SELECT 1`. |
| `PDO::FETCH_ASSOC` | Fetch rows as arrays keyed by column names. |
| `PDO::ERRMODE_EXCEPTION` | Make PDO report errors as exceptions. |

### `index.php` — request handling

`index.php` is both the request controller and the HTML page in this small project.

**`require_once`** loads a PHP file once. It prevents the same file from being included repeatedly:

```php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/crud.php';
```

`__DIR__` means the directory containing the current PHP file.

**`$_SERVER['REQUEST_METHOD']`** tells the script whether the browser sent a `GET` or `POST` request. The project handles form submissions inside the `POST` block.

**`$_POST['action'] ?? ''`** reads the form's action. The `??` operator uses an empty string when the field is missing.

**`trim()`** removes whitespace from the beginning and end of text:

```php
$name = trim($_POST['name'] ?? '');
```

The hidden input in each form tells the PHP code which operation to perform:

```html
<input type="hidden" name="action" value="add_author">
```

The main POST actions are:

| Action | What `index.php` does |
|---|---|
| `add_author` | Checks that the name is not empty, then calls `insertAuthor()`. |
| `update_author` | Validates the ID and name, then calls `updateAuthor()`. |
| `delete_author` | Validates the ID, calls `deleteAuthor()`, and catches a foreign-key/database error. |
| `add_book` | Reads the book fields, validates them, then calls `insertBook()`. |

**`filter_input()` and `FILTER_VALIDATE_INT`** validate numeric form values:

```php
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
```

The result is an integer when valid, or `false`/`null` when invalid or missing. The code also checks that IDs are greater than zero.

**`filter_var()` and `FILTER_VALIDATE_INT`** validate the optional publication year after it has been read:

```php
$year = filter_var($yearInput, FILTER_VALIDATE_INT);
```

An empty year becomes `null`; a non-empty invalid year is rejected.

The book validation checks that:

- ISBN and title are not empty.
- The author ID is a positive integer.
- The publication year is empty or a valid non-negative integer.
- Total copies is an integer of at least `1`.
- Available copies is an integer of at least `0` and no greater than total copies.

**`header('Location: ...')`** sends a redirect response to the browser. **`exit`** stops the current PHP script immediately after the redirect. This avoids processing the same POST form again if the user refreshes the page.

After the POST handling, the page loads data for display:

```php
$books = getBooksList($pdo);
$authors = getAllAuthor($pdo);
```

The `foreach` blocks in the HTML loop over these arrays and render one table row or one author option for each result.

### `test.php` — connection check

This file runs a very small database test:

```php
$result = $pdo->query('SELECT 1')->fetchColumn();

if ((int) $result === 1) {
    echo 'Database connection successful!';
}
```

`fetchColumn()` reads the first column of the first returned row. Open http://localhost:8080/test.php to run the check after the containers and database are ready.

## JavaScript functions in `index.php`

The JavaScript controls the author edit and delete confirmation modals. It does not perform database operations; the forms submit to PHP, and PHP changes the database.

### Author edit modal

- `editButtons.forEach(...)` attaches a click listener to every author Edit button.
- `button.dataset.id` and `button.dataset.name` read the values from that button's `data-id` and `data-name` attributes.
- The click handler fills the hidden ID and name fields, displays the modal with `modal.hidden = false`, and focuses the name field.
- `closeModal()` hides the modal with `modal.hidden = true`.
- The close button, Cancel button, and click on the modal backdrop all call `closeModal()`.

### Author delete modal

- `deleteButtons.forEach(...)` attaches a click listener to each author Delete button.
- The click handler copies the author's ID into the form and updates the confirmation text with `textContent`.
- It then displays the confirmation modal.
- `closeDeleteModal()` hides that modal. The close button, Cancel button, and backdrop click call it.

### Book modal code — incomplete

The file also contains `closeEditBookModal()` and `closeDeleteBookModal()`, plus code that searches for book modal elements. However, `index.php` currently does not render the elements with IDs such as `editBookModal`, `closeEditBookModal`, or `deleteBookModal`, and the book table does not render `.book-edit` or `.book-delete` buttons. The first attempt to attach a listener to a missing book-modal element can throw a JavaScript error. Book editing and deletion therefore should not be treated as working features yet.

## Docker files

### `Dockerfile`

```dockerfile
FROM php:8.3-cli
WORKDIR /var/www/html
RUN docker-php-ext-install pdo_mysql
CMD ["php", "-S", "0.0.0.0:8000"]
```

- `FROM php:8.3-cli` uses the official PHP 8.3 command-line image.
- `WORKDIR` sets the working directory inside the container.
- `docker-php-ext-install pdo_mysql` installs the PDO MySQL driver so PHP can connect to MySQL.
- `CMD` starts PHP's built-in development web server on port `8000` and listens on all container interfaces.

### `compose.yml`

Compose starts three services:

**`app`**

- Builds the image using the `Dockerfile` in the current directory.
- Maps your computer's port `8080` to the container's port `8000`.
- Mounts the project directory into `/var/www/html`, so local code changes are visible in the container.
- Receives the database connection variables.
- Waits until the `db` service passes its health check.

**`db`**

- Runs `mysql:8.4`.
- Creates the database and application user from the environment variables.
- Stores database files in the named volume `mysql_data`.
- Uses `mysqladmin ping` as a health check so Compose can tell when MySQL is ready.
- Uses `restart: unless-stopped` so Docker restarts it after an unexpected stop, unless you explicitly stopped it.

**`phpmyadmin`**

- Runs `phpmyadmin:5.2-apache`.
- Maps your computer's port `8081` to port `80` in the container.
- Connects to the MySQL service using host `db` and port `3306`.

**`depends_on` with `condition: service_healthy`** means the PHP and phpMyAdmin services wait for MySQL's health check to pass before starting. It is more reliable than only checking whether the database container has started.

## Stop the project

Stop and remove the containers and Compose network:

```bash
docker compose down
```

Your MySQL data remains in `mysql_data`.

To stop the project **and permanently delete the database volume**, use:

```bash
docker compose down -v
```

> Be careful: `-v` deletes the stored MySQL data. Do not use it when you need to keep your authors and books.

## Important improvements before production

This is a learning project. Before using it with real users or public data, consider:

1. Escape database values when printing them into HTML. Use `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')` for text and HTML attributes. Several current table cells and `data-name` attributes output database values directly.
2. Add CSRF tokens to POST forms so another website cannot trick a logged-in user's browser into submitting an action.
3. Add clear success and validation-error messages for the `status` values in the redirect URLs.
4. Finish book update and delete support in both the PHP POST handler and the HTML forms/modals. Remove or complete the current unfinished JavaScript selectors so they do not cause a runtime error.
5. Do not display raw database exception messages to public visitors. Log details on the server and show a generic error page instead.
6. Add server-side checks for ISBN format, sensible publication-year limits, and database errors such as duplicate ISBN values.

## Technologies

- PHP 8.3
- PDO / PDO MySQL
- MySQL 8.4
- Docker and Docker Compose
- phpMyAdmin
- HTML, CSS, and vanilla JavaScript
