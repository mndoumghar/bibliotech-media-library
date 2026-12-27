# Manual Test Log

Environment: Docker Compose, PHP 8.3 CLI, MySQL 8.4.

This log records tests actually run during development. A feature is not marked as passed merely because its code exists.

## Database and API checks

| Date | Area | Test | Result | Notes |
|---|---|---|---|---|
| 2026-12-27 | Docker / MySQL | Start services and verify database health | Passed | App and phpMyAdmin running; MySQL health check reported healthy. |
| 2026-12-27 | Library API | GET `/backend/public/api/library.php` | Passed | Returned 13 books, 9 members, 6 categories, and 5 loans in the tested database. |
| 2026-12-27 | Members API | GET all members | Passed | Returned the 9 members in the database. |
| 2026-12-27 | Members API | POST a new member | Passed | Created temporary test member with ID 10. |
| 2026-12-27 | Members API | PUT member ID 10 | Passed | Updated the member; GET confirmed all changed values and Suspended status. |
| 2026-12-27 | Members API | DELETE member ID 10 | Passed | API confirmed deletion; subsequent GET returned no row for ID 10. |
| 2026-12-27 | Books API | Create, update, and delete a test book | Passed | The project owner reported successful API responses for all three operations. |

## Not yet verified / incomplete

The Loans API, session guards, CSRF checks, logout flow, and multi-category book support were added in this change. They have not yet been exercised against the local Docker database, so they remain pending below.

| Area | Test or requirement | Status |
|---|---|---|
| Members frontend | Create, edit, and delete through the browser UI | Not yet tested in browser |
| Loans API | Create a loan, check available copies, record a return, and delete a loan | Implemented; runtime test pending |
| Authentication | Login, protected page redirect, unauthenticated API response, CSRF rejection, and logout | Implemented; runtime test pending |
| Book categories | Create and update a book with multiple category IDs | Implemented; runtime test pending |
| Categories screen | Add/remove category preview rows | Local preview only; category CRUD is outside the required user stories |

