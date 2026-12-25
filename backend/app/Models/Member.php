<?php

declare(strict_types=1);

use App\Models\Member;
use App\Repositories\MemberRepository;
use DateTimeImmutable;
use Throwable;

header('Content-Type: application/json; charset=utf-8');

try {
      
    $pdo = require dirname(__DIR__, 2) . '/bootstrap.php';
    $repository = new MemberRepository($pdo);

    $members = array_map(
        static function (Member $member): array {
            return [
                'id' => $member->getId(),
                'first' => $member->getFirstName(),
                'last' => $member->getLastName(),
                'email' => $member->getEmail(),
                'phone' => $member->getPhone(),
                'registered' => (new DateTimeImmutable(
                    $member->getRegistrationDate()
                ))->format('M d, Y'),
                'status' => ucfirst($member->getStatus())
            ];
        },
        $repository->findAll()
    );
    echo json_encode(
        ['data' => $members],
        JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
    );

} catch (Throwable $error) {
    error_log($error->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to load members.'
    ]);
}