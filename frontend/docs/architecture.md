# Frontend architecture

The frontend follows a small class-based architecture. It is intentionally kept simple: each folder has one clear responsibility, and the application entry point only starts the application.

## Application flow

```text
index.html
   |
   v
app.js
   |
   v
Application
   |---- Router ----------> switches the visible page
   |
   |---- LibraryStore ----> owns sample library data and operations
   |
   |---- Page classes ----> render Dashboard, Books, Members, Categories and Loans
   |
   |---- Controllers -----> handle forms, searches and table actions
   |
   |---- Common ----------> reusable sidebar, modal, toast and utilities
```

## Responsibilities

### `core/`
- `Application.js` creates the application services, pages and controllers, then connects them.
- `Router.js` manages hash-based navigation and browser Back/Forward navigation.

### `data/`
- `mockData.js` contains the initial books, members, categories and loans.
- This file is the single place to edit the preview's starting records.

### `store/`
- `LibraryStore.js` owns the data used by the frontend.
- It provides lookup methods, collection statistics and operations such as adding books, creating loans, returning loans and removing records.
- Page classes read data through the store rather than editing the arrays directly.

### `pages/`
- Each page class renders one screen.
- `BasePage.js` provides the common parent class.
- A page should contain presentation logic for its screen, not global event wiring or data ownership.

### `controllers/`
- `FormController.js` reads form values and asks the store to perform operations.
- `SearchController.js` connects each search field to its page renderer.
- `TableActionController.js` handles row actions through event delegation.

### `common/`
- `components/` contains reusable UI behavior.
- `utils/` contains shared DOM and formatting functions.

## Add a new page

1. Create a class in `pages/` that extends `BasePage`.
2. Add the page key and instance in `Application.js`.
3. Add the page section and navigation link in `index.html`.
4. The router automatically accepts the new route because its routes are created from the page registry.

## Data flow

```text
User action
    |
    v
Controller
    |
    v
LibraryStore
    |
    v
Application.renderAll()
    |
    v
Page classes update the existing HTML
```

The store is the only layer that changes library data. This keeps business rules in one place and makes the page classes easier to read.
