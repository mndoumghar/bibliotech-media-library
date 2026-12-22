<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/crud.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');

    if ($action === "add_author") {

        if ($name !== '') {
            insertAuthor($pdo, $name);

            header('Location: index.php?status=added#authors');
            exit;
        }

    } elseif ($action === "update_author") {

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        
        if ($id && $id > 0 && $name !== '') {
            updateAuthor($pdo, $id, $name);
            header('Location: index.php?status=updated#authors');
            exit;
        }

    } elseif ($action === "delete_author") {

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id && $id > 0) {
            try {
                deleteAuthor($pdo, $id);

                header('Location: index.php?status=deleted#authors');
                exit;

            } catch (PDOException $e) {
                header('Location: index.php?status=author_has_books#authors');
                exit;
            }
        }

    } elseif ($action === "add_book") {

        $isbn = trim($_POST['isbn'] ?? '');
        $title = trim($_POST['title'] ?? '');

        $authorId = filter_input(INPUT_POST, 'author_id', FILTER_VALIDATE_INT);

        $yearInput = trim($_POST['publication_year'] ?? '');
        $year = $yearInput === ''
            ? null
            : filter_var($yearInput, FILTER_VALIDATE_INT);

        $totalCopies = filter_input(INPUT_POST, 'total_copies', FILTER_VALIDATE_INT);
        $availableCopies = filter_input(INPUT_POST, 'available_copies', FILTER_VALIDATE_INT);

        $validYear = $yearInput === '' || ($year !== false && $year >= 0);

        if (
            $isbn !== '' &&
            $title !== '' &&
            $authorId && $authorId > 0 &&
            $validYear &&
            $totalCopies !== false && $totalCopies !== null && $totalCopies >= 1 &&
            $availableCopies !== false && $availableCopies !== null &&
            $availableCopies >= 0 &&
            $availableCopies <= $totalCopies
        ) {
            insertBook(
                $pdo,
                $isbn,
                $title,
                $authorId,
                $year,
                $totalCopies,
                $availableCopies
            );

            header('Location: index.php?status=book_added#books');
            exit;
        }

        header('Location: index.php?status=invalid_book#books');
        exit;

    } else {
        header('Location: index.php');
        exit;
    }

} // هذا القوس كيسد REQUEST_METHOD POST

$books = getBooksList($pdo);
$authors = getAllAuthor($pdo);

?>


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

       
    </aside>

    <main class="main">

        <!-- <header class="topbar">
            <div>
                <p class="eyebrow">LIBRARY MANAGEMENT</p>
                <h1>Dashboard</h1>
                <p class="subtitle">Manage your authors and books.</p>
            </div>

           
        </header> -->

        <!-- <section id="dashboard" class="stats">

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

        </section> -->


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

                <form  method="POST">

                    <div class="form-group">
                        <label for="author-name">Author Name</label>
                        <input type="hidden" name="action" value="add_author">
                        <input
                            type="text"
                            id="author-name"
                            name="name"
                            placeholder="Enter author name"
                        >
                    </div>

                    <button type="submit" name="submit" class="btn-primary">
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
                        <?php  foreach($authors as $author):?>
                            <tr>
                                <td><?= $author['id'] ?></td>
                                <td><?= $author['name'] ?></td>
                                <td class="actions">
                                    <button
                                            type="button"
                                            class="btn-action btn-edit author-edit"
                                            data-id="<?= (int) $author['id'] ?>"
                                            data-name="<?= $author['name'] ?>"
                                            >
                                        Edit
                                    </button>
                                    <button 
                                    type="button" 
                                    class="btn-action btn-delete author-delete"
                                    data-id="<?= (int) $author['id'] ?>"
                                    data-name="<?= $author['name'] ?>"
                                    >
                                        Delete
                                    </button>
                                </td>

                            </tr>

                        <?php endforeach?>

                    </table>
                </div>

            </div>




    <div id="editAuthorModal" class="modal" hidden>
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Author</h2>
                <button type="button" id="closeEditModal">✕</button>
            </div>

            <p>Update author information.</p>

            <form method="POST" id="editAuthorForm">

                <input type="hidden" name="action" value="update_author">

                <input type="hidden" name="id" id="edit-author-id">

                <div class="form-group">
                    <label for="edit-author-name">Author Name</label>

                    <input
                        type="text"
                        id="edit-author-name"
                        name="name"
                        placeholder="Enter author name"
                        required
                    >
                </div>

                    <div class="modal-actions">

                    <button type="button" id="cancelEditModal">
                        Cancel
                    </button>

                    <button type="submit" class="btn-primary">
                        Save Changes
                    </button>

                    </div>

            </form>

    </div>
</div>

<div id="deleteAuthorModal" class="modal" hidden>

    <div class="modal-content">

        <div class="modal-header">
            <h2>Delete Author</h2>

            <button type="button" id="closeDeleteModal">
                ✕
            </button>
        </div>

        <p id="deleteAuthorMessage">
            Are you sure you want to delete this author?
        </p>

        <form method="POST">

            <input type="hidden" name="action" value="delete_author">

            <input type="hidden" name="id" id="delete-author-id">

            <div class="modal-actions">

                <button type="button" id="cancelDeleteModal">
                    Cancel
                </button>

                <button type="submit" class="btn-delete-confirm">
                    Yes, Delete
                </button>

            </div>

        </form>

    </div>

</div>

        </section>

        <!-- books -->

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

                <form method="POST">
                    <input type="hidden" name="action" value="add_book">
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
                                    <select id="author-id" name="author_id" required>
                                    <option value="" selected disabled>Select an author</option>
                                    <?php foreach ($authors as $author): ?>
                                        <option value="<?= (int) $author['id'] ?>">
                                            <?= $author['name']?>
                                        </option>
                                    <?php endforeach; ?>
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

                    <button type="submit" class="btn-primary">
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
                            <?php foreach($books as $book ): ?>
                                <tr>
                                    <td><?=$book['id'] ?></td>
                                    <td><?=$book['isbn'] ?></td>
                                    <td><?=$book['title'] ?></td>
                                    <td><?=$book['author_name'] ?></td>
                                    <td><?=$book['publication_year'] ?></td>
                                    <td><?=$book['available_copies'] ?></td>
                                    
                                    <td class="actions">action</td> 
                                </tr>
                            <?php endforeach ?>
                        </thead>

                        <tbody>
                            <tr>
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

<script>
    const modal = document.getElementById('editAuthorModal');

    const editButtons = document.querySelectorAll('.author-edit');

    const authorId = document.getElementById('edit-author-id');
    const authorName = document.getElementById('edit-author-name');

    const closeButton = document.getElementById('closeEditModal');
    const cancelButton = document.getElementById('cancelEditModal');

    editButtons.forEach(button => {
        button.addEventListener('click', () => {
            authorId.value = button.dataset.id;
            authorName.value = button.dataset.name;
            modal.hidden = false;
            authorName.focus();
        });

    });

    function closeModal() {
        modal.hidden = true;
    }

    closeButton.addEventListener('click', closeModal);
    cancelButton.addEventListener('click', closeModal);

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });



/// button DELETE -----
const deleteModal = document.getElementById('deleteAuthorModal');

const deleteButtons = document.querySelectorAll('.author-delete');

const deleteId = document.getElementById('delete-author-id');
const deleteMessage = document.getElementById('deleteAuthorMessage');

deleteButtons.forEach(button => {
    button.addEventListener('click', () => {
        deleteId.value = button.dataset.id;

        deleteMessage.textContent =
            `Are you sure you want to delete ${button.dataset.name}?`;

        deleteModal.hidden = false;
    });
});

function closeDeleteModal() {
    deleteModal.hidden = true;
}

document.getElementById('closeDeleteModal')
    .addEventListener('click', closeDeleteModal);

document.getElementById('cancelDeleteModal')
    .addEventListener('click', closeDeleteModal);

deleteModal.addEventListener('click', event => {
    if (event.target === deleteModal) {
        closeDeleteModal();
    }
});


// Edit Book
const editBookModal = document.getElementById('editBookModal');
const editBookButtons = document.querySelectorAll('.book-edit');

const editBookId = document.getElementById('edit-book-id');
const editBookIsbn = document.getElementById('edit-book-isbn');
const editBookTitle = document.getElementById('edit-book-title');
const editBookAuthor = document.getElementById('edit-book-author');
const editBookYear = document.getElementById('edit-book-year');
const editBookTotal = document.getElementById('edit-book-total');
const editBookAvailable = document.getElementById('edit-book-available');

editBookButtons.forEach(button => {
    button.addEventListener('click', () => {
        editBookId.value = button.dataset.id;
        editBookIsbn.value = button.dataset.isbn;
        editBookTitle.value = button.dataset.title;
        editBookAuthor.value = button.dataset.authorId;
        editBookYear.value = button.dataset.year;
        editBookTotal.value = button.dataset.total;
        editBookAvailable.value = button.dataset.available;

        editBookModal.hidden = false;
        editBookTitle.focus();
    });
});

function closeEditBookModal() {
    editBookModal.hidden = true;
}

document.getElementById('closeEditBookModal')
    .addEventListener('click', closeEditBookModal);

document.getElementById('cancelEditBookModal')
    .addEventListener('click', closeEditBookModal);

editBookModal.addEventListener('click', event => {
    if (event.target === editBookModal) {
        closeEditBookModal();
    }
});


// delete book
const deleteBookModal = document.getElementById('deleteBookModal');
const deleteBookButtons = document.querySelectorAll('.book-delete');

const deleteBookId = document.getElementById('delete-book-id');
const deleteBookMessage = document.getElementById('deleteBookMessage');

deleteBookButtons.forEach(button => {
    button.addEventListener('click', () => {
        deleteBookId.value = button.dataset.id;

        deleteBookMessage.textContent =
            `Are you sure you want to delete "${button.dataset.title}"?`;

        deleteBookModal.hidden = false;
    });
});

function closeDeleteBookModal() {
    deleteBookModal.hidden = true;
}

document.getElementById('closeDeleteBookModal')
    .addEventListener('click', closeDeleteBookModal);

document.getElementById('cancelDeleteBookModal')
    .addEventListener('click', closeDeleteBookModal);

deleteBookModal.addEventListener('click', event => {
    if (event.target === deleteBookModal) {
        closeDeleteBookModal();
    }
});


</script>

</body>
</html>
