<?php

declare(strict_types=1);

require_once "config.php";


function getAllAuthor(PDO $pdo) {
      $query = "SELECT * FROM authors";
       $stmt = $pdo->prepare($query);
      $stmt->execute();
      $array = $stmt->fetchAll(PDO::FETCH_ASSOC);
      return $array;
}


function insertAuthor(PDO $pdo,string $author): int {
      $query = "INSERT INTO `authors`(`name`) VALUES (:author);";
      $stmt = $pdo->prepare($query);
      $stmt->execute([
            'author' => $author
      ]);    
      return(int) $pdo->lastInsertId();
}


function updateAuthor(PDO $pdo, int $id, string $name): int 
{
      $query = "UPDATE authors SET name = :name   WHERE id = :id";

      $stmt = $pdo->prepare($query);
      $stmt->execute([
            'name' => $name,
            'id'     => $id
      ]);

      $rowCount = (int) $stmt->rowCount(); 
      return $rowCount;
}

function deleteAuthor(PDO $pdo, int $id): int {
      $query = "DELETE FROM authors WHERE id = :id";
      $stmt = $pdo->prepare($query);
      $stmt->execute([
            'id'     => $id
      ]);

      $rowCount = (int) $stmt->rowCount(); 
      return $rowCount;
}



function getBooksList(PDO $pdo): array
{
    $query = "
        SELECT
            b.id,
            b.isbn,
            b.title,
            b.author_id,
            a.name AS author_name,
            b.publication_year,
            b.total_copies,
            b.available_copies
        FROM books b
        INNER JOIN authors a ON b.author_id = a.id
        ORDER BY b.id DESC
    ";

    $stmt = $pdo->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function insertBook(
         
    PDO $pdo,
    string $isbn,
    string $title,
    int $authorId,
    ?int $year,
    int $totalCopies,
    int $availableCopies
): int {

    $query = "
        INSERT INTO books (
            isbn,
            title,
            author_id,
            publication_year,
            total_copies,
            available_copies
        )
        VALUES (
            :isbn,
            :title,
            :author_id,
            :year,
            :total_copies,
            :available_copies
        )
    ";

    $stmt = $pdo->prepare($query);

    $stmt->execute([
        'isbn' => $isbn,
        'title' => $title,
        'author_id' => $authorId,
        'year' => $year,
        'total_copies' => $totalCopies,
        'available_copies' => $availableCopies
    ]);

    return (int) $pdo->lastInsertId();
}








