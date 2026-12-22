
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="app">

    <aside class="sidebar">
        <a href="#dashboard" class="brand">
            <span class="brand-icon">B</span>
            BiblioTech
        </a>

        <p class="menu-label">MENU</p>

        <nav>
            <a href="#dashboard" class="nav-link active">
                <span>▦</span> Dashboard
            </a>
            <a href="#authors" class="nav-link">
                <span>♙</span> Authors
            </a>
            <a href="#books" class="nav-link">
                <span>▤</span> Books
            </a>
        </nav>

        <div class="sidebar-bottom">
            <span>PDO + MySQL Workshop</span>
            <small>Library Management</small>
        </div>
    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <p class="eyebrow">LIBRARY MANAGEMENT</p>
                <h1>Dashboard</h1>
                <p class="subtitle">Manage your authors and books.</p>
            </div>

            <span class="status">
                <span class="status-dot"></span>
                System ready
            </span>
        </header>

        <section id="dashboard" class="stats">

            <article class="stat-card">
                <div class="stat-icon blue">♙</div>
                <p>Total Authors</p>
                <h2>--</h2>
                <small>Registered authors</small>
            </article>

            <article class="stat-card">
                <div class="stat-icon purple">▤</div>
                <p>Total Books</p>
                <h2>--</h2>
                <small>Registered books</small>
            </article>

            <article class="stat-card">
                <div class="stat-icon green">▣</div>
                <p>Total Copies</p>
                <h2>--</h2>
                <small>Available and borrowed</small>
            </article>

        </section>

        <!-- AUTHORS -->

        <section id="authors" class="section">

            <div class="section-heading">
                <div>
                    <h2>Authors Management</h2>
                    <p>Add and manage library authors.</p>
                </div>
                <span class="count">Authors</span>
            </div>

            <div class="card">

                <h3>Add New Author</h3>

                <form action="#" method="POST">

                    <div class="form-group">
                        <label for="author-name">Author Name</label>
                        <input
                            type="text"
                            id="author-name"
                            name="name"
                            placeholder="Enter author name"
                        >
                    </div>

                    <button type="button" class="btn-primary">
                        + Add Author
                    </button>

                </form>

            </div>

            <div class="card table-card">

                <h3>Authors List</h3>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Author Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td colspan="3" class="empty">
                                    No authors to display.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

        </section>

        <!-- BOOKS -->

        <section id="books" class="section">

            <div class="section-heading">
                <div>
                    <h2>Books Management</h2>
                    <p>Add and manage library books.</p>
                </div>
                <span class="count">Books</span>
            </div>

            <div class="card">

                <h3>Add New Book</h3>

                <form action="#" method="POST">

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="isbn">ISBN</label>
                            <input
                                type="text"
                                id="isbn"
                                name="isbn"
                                placeholder="9780132350884"
                            >
                        </div>

                        <div class="form-group">
                            <label for="title">Book Title</label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                placeholder="Enter book title"
                            >
                        </div>

                        <div class="form-group">
                            <label for="author-id">Author</label>
                            <select id="author-id" name="author_id">
                                <option value="">Select an author</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="year">Publication Year</label>
                            <input
                                type="number"
                                id="year"
                                name="publication_year"
                                placeholder="2026"
                            >
                        </div>

                        <div class="form-group">
                            <label for="total">Total Copies</label>
                            <input
                                type="number"
                                id="total"
                                name="total_copies"
                                value="1"
                                min="1"
                            >
                        </div>

                        <div class="form-group">
                            <label for="available">Available Copies</label>
                            <input
                                type="number"
                                id="available"
                                name="available_copies"
                                value="1"
                                min="0"
                            >
                        </div>

                    </div>

                    <button type="button" class="btn-primary">
                        + Add Book
                    </button>

                </form>

            </div>

            <div class="card table-card">

                <h3>Books List</h3>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ISBN</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Year</th>
                                <th>Copies</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td colspan="7" class="empty">
                                    No books to display.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

        </section>

        <footer>
            BiblioTech · PHP PDO & MySQL Workshop
        </footer>

    </main>

</div>

</body>
</html>
