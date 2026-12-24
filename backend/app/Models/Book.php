<?php

declare(strict_types=1);

namespace App\Models;

final class Book
{
    public function __construct(
        private string $title,
        private string $author,
        private string $isbn,
        private ?int $publicationYear,
        private int $numberOfCopies,
        private ?int $id = null
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function getPublicationYear(): ?int
    {
        return $this->publicationYear;
    }

    public function getNumberOfCopies(): int
    {
        return $this->numberOfCopies;
    }
}