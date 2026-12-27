# Application architecture

BiblioTech uses a small PHP backend and a vanilla JavaScript frontend. The frontend reads the library collections from the PHP API and uses dedicated services for database-backed Books and Members operations.

## Request flow

```text
Browser
  |
  v
frontend/index.php -> app.js -> Application
                               |
              +----------------+----------------+
              |                |                |
              v                v                v
        LibraryService    BookService      MemberService
              |                |                |
              v                v                v
         library.php       books.php        member.php
              |                |                |
              +----------------+----------------+
                               |
                               v
                         Repositories
                               |
                               v
                            PDO
                               |
                               v
                            MySQL
```

## Backend

- `backend/bootstrap.php` registers the `App\\` autoloader and returns the PDO connection.
- `backend/app/Core/Database.php` configures PDO with exception mode, associative fetches, and native prepared statements.
- `backend/app/Models/` contains the Book and Member models.
- `backend/app/Repositories/` contains SQL access methods for Books, Members, and the combined library read model.
- `backend/public/api/` contains the JSON endpoints.
- `auth.php` starts the session and protects pages and APIs; mutating API requests require a CSRF token.

## Frontend

- `core/Application.js` creates the store, services, pages, and controllers.
- `services/LibraryService.js` loads books, members, categories, and loans.
- `services/BookService.js` sends the Books CRUD requests.
- `services/MemberService.js` sends the Members CRUD requests.
- `services/LoanService.js` sends loan creation, return, and delete requests.
- `store/LibraryStore.js` normalizes API data and exposes it to the pages.
- `controllers/FormController.js` handles the Books, Members, and Loans forms.
- `controllers/TableActionController.js` handles edit, return, and delete actions.
- `pages/` renders the dashboard and the four library sections.

## Members CRUD flow

```text
Member form / table action
        |
        v
FormController / TableActionController
        |
        v
MemberService
        |
        v
backend/public/api/member.php
        |
        v
MemberRepository
        |
        v
MySQL members table
        |
        v
LibraryService refresh
        |
        v
LibraryStore -> MembersPage
```

The library endpoint is used after a successful create, update, or delete so the frontend displays the current MySQL state.

## Data persistence status

Books, Members, and Loans changes are persisted through their APIs. Book-category associations support multiple selected categories. The Categories screen's add/remove preview remains local because category CRUD is not required by the B9 user stories.
