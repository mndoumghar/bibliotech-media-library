<?php

declare(strict_types=1);

namespace App\Models;


final class Member
{
    public function __construct(
        private string $firstName,
        private string $lastName,
        private string $email,
        private ?string $phone,
        private string $registrationDate,
        private string $status,
        private ?int $id = null
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getRegistrationDate(): string
    {
        return $this->registrationDate;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
}