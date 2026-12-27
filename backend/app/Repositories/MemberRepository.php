<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Member;
use InvalidArgumentException;
use PDO;

final class MemberRepository
{
    public function __construct(
        private PDO $pdo
    ) {}

    public function findAll(): array
    {
        $sql = "
            SELECT
                id,
                first_name,
                last_name,
                email,
                phone,
                registration_date,
                status
            FROM members
            ORDER BY id DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return array_map(
            fn(array $row): Member => $this->mapToMember($row),
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    public function findById(int $id): ?Member
    {
        $sql = "
            SELECT
                id,
                first_name,
                last_name,
                email,
                phone,
                registration_date,
                status
            FROM members
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->mapToMember($row) : null;
    }

    public function create(Member $member): int
    {
        $sql = "
            INSERT INTO members (
                first_name,
                last_name,
                email,
                phone,
                registration_date,
                status
            )
            VALUES (
                :first_name,
                :last_name,
                :email,
                :phone,
                :registration_date,
                :status
            )
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'first_name' => $member->getFirstName(),
            'last_name' => $member->getLastName(),
            'email' => $member->getEmail(),
            'phone' => $member->getPhone(),
            'registration_date' => $member->getRegistrationDate(),
            'status' => $member->getStatus()
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(Member $member): int
    {
        $id = $member->getId();

        if ($id === null) {
            throw new InvalidArgumentException(
                'Cannot update a member without an ID.'
            );
        }

        $sql = "
            UPDATE members
            SET
                first_name = :first_name,
                last_name = :last_name,
                email = :email,
                phone = :phone,
                status = :status
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'first_name' => $member->getFirstName(),
            'last_name' => $member->getLastName(),
            'email' => $member->getEmail(),
            'phone' => $member->getPhone(),
            'status' => $member->getStatus(),
            'id' => $id
        ]);

        return $stmt->rowCount();
    }

    public function hasLoans(int $id): bool
    {
        $sql = "
            SELECT 1
            FROM loans
            WHERE member_id = :id
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return (bool) $stmt->fetchColumn();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM members WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    private function mapToMember(array $row): Member
    {
        return new Member(
            firstName: $row['first_name'],
            lastName: $row['last_name'],
            email: $row['email'],
            phone: $row['phone'],
            registrationDate: $row['registration_date'],
            status: $row['status'],
            id: (int) $row['id']
        );
    }
}
