<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

try {
    $pdo = require dirname(__DIR__, 2) . '/bootstrap.php';

    $repository = new App\Repositories\MemberRepository($pdo);

    switch ($method) {
        case 'GET':
            $members = array_map(
                static fn(App\Models\Member $member): array => [
                    'id' => $member->getId(),
                    'first' => $member->getFirstName(),
                    'last' => $member->getLastName(),
                    'email' => $member->getEmail(),
                    'phone' => $member->getPhone(),
                    'registered' => (new \DateTimeImmutable(
                        $member->getRegistrationDate()
                    ))->format('M d, Y'),
                    'status' => ucfirst($member->getStatus())
                ],
                $repository->findAll()
            );

            echo json_encode(
                ['data' => $members],
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
            );

            break;

        case 'POST':
            $payload = json_decode(
                file_get_contents('php://input'),
                true
            );

            if (
                json_last_error() !== JSON_ERROR_NONE ||
                !is_array($payload)
            ) {
                http_response_code(400);

                echo json_encode([
                    'error' => 'Invalid JSON body.'
                ]);

                break;
            }

            $first = $payload['first'] ?? null;
            $last = $payload['last'] ?? null;
            $email = $payload['email'] ?? null;
            $phone = $payload['phone'] ?? null;

            if (
                !is_string($first) ||
                !is_string($last) ||
                !is_string($email) ||
                ($phone !== null && !is_string($phone))
            ) {
                http_response_code(422);

                echo json_encode([
                    'error' => 'Invalid member data types.'
                ]);

                break;
            }

            $first = trim($first);
            $last = trim($last);
            $email = trim($email);
            $phone = $phone !== null ? trim($phone) : null;

            if ($phone === '') {
                $phone = null;
            }

            if ($first === '' || $last === '' || $email === '') {
                http_response_code(422);

                echo json_encode([
                    'error' => 'First name, last name and email are required.'
                ]);

                break;
            }

            if (
                strlen($first) > 100 ||
                strlen($last) > 100 ||
                strlen($email) > 254 ||
                ($phone !== null && strlen($phone) > 30)
            ) {
                http_response_code(422);

                echo json_encode([
                    'error' => 'One or more fields exceed the allowed length.'
                ]);

                break;
            }

            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                http_response_code(422);

                echo json_encode([
                    'error' => 'Invalid email format.'
                ]);

                break;
            }

            $member = new App\Models\Member(
                firstName: $first,
                lastName: $last,
                email: $email,
                phone: $phone,
                registrationDate: (new \DateTimeImmutable())->format('Y-m-d'),
                status: 'active'
            );

            $id = $repository->create($member);

            http_response_code(201);

            echo json_encode(
                [
                    'data' => [
                        'id' => $id
                    ],
                    'message' => 'Member created successfully.'
                ],
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
            );

            break;
            case 'PUT':
    $payload = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (
        json_last_error() !== JSON_ERROR_NONE ||
        !is_array($payload)
    ) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON body.']);
        break;
    }

    $id = filter_var($payload['id'] ?? null, FILTER_VALIDATE_INT);
    $first = $payload['first'] ?? null;
    $last = $payload['last'] ?? null;
    $email = $payload['email'] ?? null;
    $phone = $payload['phone'] ?? null;
    $status = $payload['status'] ?? null;

    if (
        $id === false || $id < 1 ||
        !is_string($first) ||
        !is_string($last) ||
        !is_string($email) ||
        ($phone !== null && !is_string($phone)) ||
        !is_string($status)
    ) {
        http_response_code(422);
        echo json_encode(['error' => 'Invalid member data.']);
        break;
    }

    $first = trim($first);
    $last = trim($last);
    $email = trim($email);
    $phone = $phone !== null ? trim($phone) : null;
    $status = strtolower(trim($status));

    if ($phone === '') {
        $phone = null;
    }

    if (
        $first === '' ||
        $last === '' ||
        $email === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !in_array($status, ['active', 'suspended'], true)
    ) {
        http_response_code(422);
        echo json_encode(['error' => 'Invalid member information.']);
        break;
    }

    if (
        strlen($first) > 100 ||
        strlen($last) > 100 ||
        strlen($email) > 254 ||
        ($phone !== null && strlen($phone) > 30)
    ) {
        http_response_code(422);
        echo json_encode(['error' => 'Field length exceeded.']);
        break;
    }

    $existingMember = $repository->findById($id);

    if ($existingMember === null) {
        http_response_code(404);
        echo json_encode(['error' => 'Member not found.']);
        break;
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

    http_response_code(200);

    echo json_encode([
        'data' => ['id' => $id],
        'message' => 'Member updated successfully.'
    ]);

    break;

        default:
            header('Allow: GET, POST');
            http_response_code(405);

            echo json_encode([
                'error' => 'Method not allowed.'
            ]);

            break;
    }
} catch (\PDOException $error) {
    error_log($error->getMessage());

    if (($error->errorInfo[1] ?? null) === 1062) {
        http_response_code(409);

        echo json_encode([
            'error' => 'A member with this email already exists.'
        ]);
    } else {
        http_response_code(500);

        echo json_encode([
            'error' => 'Unable to process member request.'
        ]);
    }
} catch (\Throwable $error) {
    error_log($error->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to process member request.'
    ]);
}