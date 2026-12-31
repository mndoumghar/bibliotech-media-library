
START TRANSACTION;


-- Local demonstration account. The password is documented in README.md.
-- Re-running this seed resets this demo account to the documented demo password.
INSERT INTO users (full_name, email, password_hash, role)
VALUES (
    'Demo Librarian',
    'admin@bibliotech.test',
    '$2y$12$Lsc5DcIpqsdMSaT62Dtu1eBXBZEg0b1GZ0VgrubA6KfkzAui8dpn6',
    'librarian'
)
ON DUPLICATE KEY UPDATE
    full_name = 'Demo Librarian',
    password_hash = '$2y$12$Lsc5DcIpqsdMSaT62Dtu1eBXBZEg0b1GZ0VgrubA6KfkzAui8dpn6',
    role = 'librarian';

INSERT IGNORE INTO categories (label, description) VALUES
('Programming', 'Books about programming languages and software development.'),
('Web Development', 'Frontend, backend, and full-stack web development.'),
('Databases', 'Database design, SQL, and data architecture.'),
('Science Fiction', 'Fiction focused on science and imagined futures.'),
('Fantasy', 'Fantasy stories and imaginary worlds.'),
('Literature', 'Classic and modern literary works.'),
('Psychology', 'Human behavior, habits, and decision-making.'),
('History', 'Historical research and world history.'),
('Productivity', 'Focus, work habits, and personal effectiveness.'),
('Mathematics', 'Mathematics, algorithms, and problem solving.');

INSERT IGNORE INTO members
(first_name, last_name, email, phone, registration_date, status)
VALUES
('Amina', 'El Fassi', 'amina.elfassi@example.test', '+212600000101', DATE_SUB(CURRENT_DATE(), INTERVAL 180 DAY), 'active'),
('Youssef', 'Amrani', 'youssef.amrani@example.test', '+212600000102', DATE_SUB(CURRENT_DATE(), INTERVAL 150 DAY), 'active'),
('Sara', 'Bennani', 'sara.bennani@example.test', '+212600000103', DATE_SUB(CURRENT_DATE(), INTERVAL 120 DAY), 'active'),
('Omar', 'Idrissi', 'omar.idrissi@example.test', '+212600000104', DATE_SUB(CURRENT_DATE(), INTERVAL 110 DAY), 'active'),
('Salma', 'Alaoui', 'salma.alaoui@example.test', '+212600000105', DATE_SUB(CURRENT_DATE(), INTERVAL 95 DAY), 'active'),
('Adam', 'Chraibi', 'adam.chraibi@example.test', '+212600000106', DATE_SUB(CURRENT_DATE(), INTERVAL 90 DAY), 'active'),
('Nour', 'El Mansouri', 'nour.elmansouri@example.test', '+212600000107', DATE_SUB(CURRENT_DATE(), INTERVAL 75 DAY), 'active'),
('Mehdi', 'Berrada', 'mehdi.berrada@example.test', '+212600000108', DATE_SUB(CURRENT_DATE(), INTERVAL 60 DAY), 'active'),
('Hiba', 'Tazi', 'hiba.tazi@example.test', '+212600000109', DATE_SUB(CURRENT_DATE(), INTERVAL 50 DAY), 'active'),
('Hamza', 'Lahlou', 'hamza.lahlou@example.test', '+212600000110', DATE_SUB(CURRENT_DATE(), INTERVAL 45 DAY), 'suspended'),
('Imane', 'Rami', 'imane.rami@example.test', '+212600000111', DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY), 'active'),
('Anas', 'Fikri', 'anas.fikri@example.test', '+212600000112', DATE_SUB(CURRENT_DATE(), INTERVAL 20 DAY), 'active');

INSERT IGNORE INTO books
(title, author, isbn, publication_year, number_of_copies)
VALUES
('Clean Code', 'Robert C. Martin', '9780132350884', 2008, 4),
('The Pragmatic Programmer', 'David Thomas and Andrew Hunt', '9780135957059', 2019, 3),
('PHP and MySQL Web Development', 'Luke Welling and Laura Thomson', '9780321833891', 2016, 3),
('Learning SQL', 'Alan Beaulieu', '9781492057611', 2020, 5),
('Designing Data-Intensive Applications', 'Martin Kleppmann', '9781449373320', 2017, 2),
('You Do Not Know JS Yet', 'Kyle Simpson', '9781098115747', 2020, 4),
('Eloquent JavaScript', 'Marijn Haverbeke', '9781593279509', 2018, 3),
('The Go Programming Language', 'Alan A. A. Donovan and Brian W. Kernighan', '9780134190440', 2015, 2),
('Introduction to Algorithms', 'Thomas H. Cormen and others', '9780262046305', 2022, 2),
('The Hobbit', 'J. R. R. Tolkien', '9780547928227', 1937, 5),
('Nineteen Eighty-Four', 'George Orwell', '9780451524935', 1949, 4),
('Atomic Habits', 'James Clear', '9780735211292', 2018, 5),
('Sapiens', 'Yuval Noah Harari', '9780062316097', 2015, 3),
('Deep Work', 'Cal Newport', '9781455586691', 2016, 4),
('The Psychology of Money', 'Morgan Housel', '9780857197689', 2020, 3);

INSERT IGNORE INTO book_categories (book_id, category_id)
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Programming' WHERE b.isbn = '9780132350884'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Programming' WHERE b.isbn = '9780135957059'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Web Development' WHERE b.isbn = '9780321833891'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Databases' WHERE b.isbn = '9780321833891'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Databases' WHERE b.isbn = '9781492057611'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Programming' WHERE b.isbn = '9781492057611'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Databases' WHERE b.isbn = '9781449373320'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Programming' WHERE b.isbn = '9781098115747'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Web Development' WHERE b.isbn = '9781593279509'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Programming' WHERE b.isbn = '9781593279509'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Programming' WHERE b.isbn = '9780134190440'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Mathematics' WHERE b.isbn = '9780262046305'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Fantasy' WHERE b.isbn = '9780547928227'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Literature' WHERE b.isbn = '9780451524935'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Science Fiction' WHERE b.isbn = '9780451524935'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Psychology' WHERE b.isbn = '9780735211292'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Productivity' WHERE b.isbn = '9780735211292'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'History' WHERE b.isbn = '9780062316097'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Productivity' WHERE b.isbn = '9781455586691'
UNION ALL
SELECT b.id, c.id FROM books b JOIN categories c ON c.label = 'Psychology' WHERE b.isbn = '9780857197689';


INSERT INTO loans
(loan_date, expected_return_date, actual_return_date, member_id, book_id)
SELECT
    DATE_SUB(CURRENT_DATE(), INTERVAL demo.days_ago DAY),
    DATE_ADD(DATE_SUB(CURRENT_DATE(), INTERVAL demo.days_ago DAY), INTERVAL 14 DAY),
    CASE
        WHEN demo.returned_days_ago IS NULL THEN NULL
        ELSE DATE_SUB(CURRENT_DATE(), INTERVAL demo.returned_days_ago DAY)
    END,
    m.id,
    b.id
FROM (
    SELECT 'amina.elfassi@example.test' AS member_email, '9780132350884' AS isbn, 60 AS days_ago, 48 AS returned_days_ago
    UNION ALL SELECT 'youssef.amrani@example.test', '9781492057611', 50, 42
    UNION ALL SELECT 'sara.bennani@example.test', '9780735211292', 35, 23
    UNION ALL SELECT 'omar.idrissi@example.test', '9780547928227', 30, 25
    UNION ALL SELECT 'nour.elmansouri@example.test', '9781449373320', 25, 12
    UNION ALL SELECT 'amina.elfassi@example.test', '9780134190440', 4, NULL
    UNION ALL SELECT 'mehdi.berrada@example.test', '9780451524935', 8, NULL
    UNION ALL SELECT 'hiba.tazi@example.test', '9781593279509', 10, NULL
    UNION ALL SELECT 'imane.rami@example.test', '9780321833891', 6, NULL
    UNION ALL SELECT 'adam.chraibi@example.test', '9780135957059', 22, NULL
    UNION ALL SELECT 'salma.alaoui@example.test', '9780857197689', 25, NULL
    UNION ALL SELECT 'anas.fikri@example.test', '9781455586691', 19, NULL
) AS demo
INNER JOIN members m ON m.email = demo.member_email
INNER JOIN books b ON b.isbn = demo.isbn
WHERE NOT EXISTS (
    SELECT 1
    FROM loans existing
    WHERE existing.member_id = m.id
      AND existing.book_id = b.id
      AND existing.loan_date = DATE_SUB(CURRENT_DATE(), INTERVAL demo.days_ago DAY)
);

COMMIT;
