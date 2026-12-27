<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$respond = static function (array $payload, int $status = 200): void {
    http_response_code($status);

    echo json_encode(
        $payload,
        JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
    );

    exit;
};

require_once dirname(__DIR__, 3) . '/auth.php';
requireApiAuthentication();

if (in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['POST', 'PUT', 'DELETE'], true)) {
    requireApiCsrf();
}

try {
    $pdo = require dirname(__DIR__, 2) . '/bootstrap.php';
    $repository = new App\Repositories\MemberRepository($pdo);
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($method === 'GET') {
        $members = array_map(
            static fn(App\Models\Member $member): array => [
                'id' => $member->getId(),
                'first' => $member->getFirstName(),
                'last' => $member->getLastName(),
                'email' => $member->getEmail(),
                'phone' => $member->getPhone(),
                'registered' => (new DateTimeImmutable(
                    $member->getRegistrationDate()
                ))->format('M d, Y'),
                'status' => ucfirst($member->getStatus())
            ],
            $repository->findAll()
        );

        $respond(['data' => $members]);
    }

    if ($method === 'DELETE') {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if ($id === false || $id < 1) {
            $respond(['error' => 'A valid member ID is required.'], 400);
        }

        if ($repository->findById($id) === null) {
            $respond(['error' => 'Member not found.'], 404);
        }

        if ($repository->hasLoans($id)) {
            $respond([
                'error' => 'This member cannot be deleted because loan history references it.'
            ], 409);
        }

        if (!$repository->delete($id)) {
            $respond(['error' => 'Member could not be deleted.'], 409);
        }

        $respond([
            'data' => ['id' => $id],
            'message' => 'Member deleted successfully.'
        ]);
    }

    if (!in_array($method, ['POST', 'PUT'], true)) {
        header('Allow: GET, POST, PUT, DELETE');
        $respond(['error' => 'Method not allowed.'], 405);
    }

    $payload = json_decode(
        (string) file_get_contents('php://input'),
        true,
        512,
        JSON_THROW_ON_ERROR
    );

    if (!is_array($payload)) {
        $respond(['error' => 'A JSON object is required.'], 400);
    }

    $first = is_string($payload['first'] ?? null)
        ? trim($payload['first'])
        : '';
    $last = is_string($payload['last'] ?? null)
        ? trim($payload['last'])
        : '';
    $email = is_string($payload['email'] ?? null)
        ? trim($payload['email'])
        : '';
    $phoneValue = $payload['phone'] ?? null;

    if ($phoneValue !== null && !is_string($phoneValue)) {
        $respond(['error' => 'Phone must be a string or null.'], 422);
    }

    $phone = is_string($phoneValue) ? trim($phoneValue) : null;

    if ($phone === '') {
        $phone = null;
    }

    $statusValue = $payload['status'] ?? ($method === 'POST' ? 'active' : null);
    $status = is_string($statusValue) ? strtolower(trim($statusValue)) : '';

    if ($first === '' || $last === '' || $email === '') {
        $respond([
            'error' => 'First name, last name and email are required.'
        ], 422);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $respond(['error' => 'Enter a valid email address.'], 422);
    }

    if (!in_array($status, ['active', 'suspended'], true)) {
        $respond(['error' => 'Status must be active or suspended.'], 422);
    }

    if (
        strlen($first) > 100 ||
        strlen($last) > 100 ||
        strlen($email) > 254 ||
        ($phone !== null && strlen($phone) > 30)
    ) {
        $respond([
            'error' => 'One or more fields exceed the database length limits.'
        ], 422);
    }

    if ($method === 'POST') {
        $member = new App\Models\Member(
            firstName: $first,
            lastName: $last,
            email: $email,
            phone: $phone,
            registrationDate: (new DateTimeImmutable())->format('Y-m-d'),
            status: $status
        );

        $id = $repository->create($member);

        $respond([
            'data' => ['id' => $id],
            'message' => 'Member created successfully.'
        ], 201);
    }

    $id = filter_var($payload['id'] ?? null, FILTER_VALIDATE_INT);

    if ($id === false || $id < 1) {
        $respond(['error' => 'A valid member ID is required.'], 400);
    }

    $existingMember = $repository->findById($id);

    if ($existingMember === null) {
        $respond(['error' => 'Member not found.'], 404);
    }

    $member = new App\Models\Member(
        firstName: $first,
        lastName: $last,
        email: $email,
        phone: $phone,
        registrationDate: $existingMember->getRegistrationDate(),
        status: $status,
        id: $id
    );

    $repository->update($member);

    $respond([
        'data' => ['id' => $id],
        'message' => 'Member updated successfully.'
    ]);

} catch (JsonException $error) {
    $respond(['error' => 'The request body contains invalid JSON.'], 400);

} catch (InvalidArgumentException $error) {
    $respond(['error' => $error->getMessage()], 422);

} catch (PDOException $error) {
    error_log($error->getMessage());

    $driverError = $error->errorInfo[1] ?? null;

    if ($driverError === 1062) {
        $respond([
            'error' => 'A member with this email already exists.'
        ], 409);
    }

    if ($driverError === 1451) {
        $respond([
            'error' => 'This member cannot be deleted because loan history references it.'
        ], 409);
    }

    $respond(['error' => 'A database error prevented the member operation.'], 500);

} catch (Throwable $error) {
    error_log($error->getMessage());

    $respond(['error' => 'An unexpected error prevented the member operation.'], 500);
}
