# BiblioTech — Frontend

A static frontend preview for the BiblioTech library management project.

The interface keeps the existing BiblioTech dashboard design. Its JavaScript is organized into small ES modules using classes and clear responsibilities.

## Run locally

Use a local web server because the project uses JavaScript ES modules.

From this `frontend` directory, run:

```bash
python -m http.server 5500
```

Then open:

```text
http://localhost:5500
```

You can also use the VS Code Live Server extension.

## Project structure

```text
frontend/
├── index.html
├── README.md
├── LICENSE-VOLT.md
├── docs/
│   └── architecture.md
└── assets/
    ├── vendor/
    │   └── bootstrap/
    │       ├── bootstrap.min.css
    │       └── bootstrap.bundle.min.js
    ├── css/
    │   └── volt.css
    ├── img/
    │   └── favicon.svg
    └── js/
        ├── app.js
        ├── core/
        │   ├── Application.js
        │   └── Router.js
        ├── data/
        │   └── mockData.js
        ├── store/
        │   └── LibraryStore.js
        ├── common/
        │   ├── components/
        │   │   ├── ModalManager.js
        │   │   ├── Sidebar.js
        │   │   └── Toast.js
        │   └── utils/
        │       ├── dom.js
        │       └── formatters.js
        ├── controllers/
        │   ├── FormController.js
        │   ├── SearchController.js
        │   └── TableActionController.js
        └── pages/
            ├── BasePage.js
            ├── BooksPage.js
            ├── CategoriesPage.js
            ├── DashboardPage.js
            ├── LoansPage.js
            └── MembersPage.js
```

## Main responsibilities

| Location | Responsibility |
|---|---|
| `core/` | Application startup and page routing |
| `data/` | Initial sample data only |
| `store/` | Library data access, validation and state changes |
| `common/components/` | Reusable UI components |
| `common/utils/` | Small shared DOM and formatting helpers |
| `controllers/` | Form, search and table-action events |
| `pages/` | Rendering for each screen |
| `vendor/` | Third-party Bootstrap files |

## Important notes

- This is a frontend preview. It does not connect to PHP, PDO, MySQL or an API.
- Sample data is stored in browser memory and resets after a page reload.
- Add, return and remove actions update only the current preview session.
- The existing page layout, colors, tables, modals and responsive styling are retained.
- `volt.css` is the local theme stylesheet used by this preview. It is not presented as the official compiled Volt distribution.
- Bootstrap is loaded from local vendor files; there is no CDN dependency.

See [`docs/architecture.md`](docs/architecture.md) for the application flow and module responsibilities.
