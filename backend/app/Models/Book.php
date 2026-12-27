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
        private ?int $id = null,
        private ?int $categoryId = null,
        private string $category = 'Uncategorized',
        private int $borrowedCount = 0,
        private array $categoryIds = []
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

    public function getCategoryId(): ?int
    {
        return $this->categoryId;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getCategoryIds(): array
    {
        return $this->categoryIds;
    }

    public function getBorrowedCount(): int
    {
        return $this->borrowedCount;
    }

    public function getAvailableCopies(): int
    {
        return max(0, $this->numberOfCopies - $this->borrowedCount);
    }
}
