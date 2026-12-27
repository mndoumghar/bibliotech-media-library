# Manual Test Log

Environment: Docker Compose, PHP 8.3 CLI, MySQL 8.4.

This log records tests actually run during development. A feature is not marked as passed merely because its code exists.

## Database and API checks

| Date | Area | Test | Result | Notes |
|---|---|---|---|---|
| 2026-12-25 | Docker / MySQL | Start services and verify database health | Passed | App and phpMyAdmin running; MySQL health check reported healthy. |
| 2026-12-25 | Library API | GET `/backend/public/api/library.php` | Passed | Returned 13 books, 9 members, 6 categories, and 5 loans in the tested database. |
| 2026-12-25 | Members API | GET all members | Passed | Returned the 9 members in the database. |
| 2026-12-25 | Members API | POST a new member | Passed | Created temporary test member with ID 10. |
| 2026-12-25 | Members API | PUT member ID 10 | Passed | Updated the member; GET confirmed all changed values and Suspended status. |
| 2026-12-25 | Members API | DELETE member ID 10 | Passed | API confirmed deletion; subsequent GET returned no row for ID 10. |
| 2026-12-25 | Books API | Create, update, and delete a test book | Passed | The project owner reported successful API responses for all three operations. |

## Not yet verified / incomplete

| Area | Test or requirement | Status |
|---|---|---|
| Members frontend | Create, edit, and delete through the browser UI | Not yet tested in browser |
| Loans | Persist new loans and mark returns in MySQL | Not implemented |
| Authentication | Logout and protect application/API routes with the session | Incomplete |
| Categories | Persist category changes in MySQL | Not implemented |

