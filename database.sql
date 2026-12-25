CREATE DATABASE IF NOT EXISTS bibliotech
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_0900_ai_ci;

USE bibliotech;

CREATE TABLE IF NOT EXISTS members (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(30),
    registration_date DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active',

    CONSTRAINT uq_members_email UNIQUE (email),
    CONSTRAINT chk_members_status
        CHECK (status IN ('active', 'suspended'))
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS books (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    isbn VARCHAR(20) NOT NULL,
    publication_year SMALLINT UNSIGNED,
    number_of_copies SMALLINT UNSIGNED NOT NULL DEFAULT 1,

    CONSTRAINT uq_books_isbn UNIQUE (isbn),
    CONSTRAINT chk_books_publication_year
        CHECK (
            publication_year IS NULL
            OR publication_year BETWEEN 1 AND 9999
        ),
    CONSTRAINT chk_books_copies
        CHECK (number_of_copies >= 0)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(100) NOT NULL,
    description TEXT,

    CONSTRAINT uq_categories_label UNIQUE (label)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS book_categories (
    book_id BIGINT UNSIGNED NOT NULL,
    category_id BIGINT UNSIGNED NOT NULL,

    PRIMARY KEY (book_id, category_id),

    CONSTRAINT fk_book_categories_book
        FOREIGN KEY (book_id)
        REFERENCES books (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_book_categories_category
        FOREIGN KEY (category_id)
        REFERENCES categories (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_book_categories_category (category_id)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS loans (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    loan_date DATE NOT NULL,
    expected_return_date DATE NOT NULL,
    actual_return_date DATE DEFAULT NULL,
    member_id BIGINT UNSIGNED NOT NULL,
    book_id BIGINT UNSIGNED NOT NULL,

    CONSTRAINT fk_loans_member
        FOREIGN KEY (member_id)
        REFERENCES members (id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_loans_book
        FOREIGN KEY (book_id)
        REFERENCES books (id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT chk_loans_expected_date
        CHECK (expected_return_date >= loan_date),

    CONSTRAINT chk_loans_actual_date
        CHECK (
            actual_return_date IS NULL
            OR actual_return_date >= loan_date
        ),

    INDEX idx_loans_member_date (member_id, loan_date),
    INDEX idx_loans_book_date (book_id, loan_date),
    INDEX idx_loans_due_date (expected_return_date, actual_return_date)
) ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(254) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'librarian',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT uq_users_email UNIQUE (email),

    CONSTRAINT chk_users_role
        CHECK (role IN ('librarian', 'manager'))
) ENGINE = InnoDB;