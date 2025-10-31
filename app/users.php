<?php
require __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = getPdo();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $statement = $pdo->query('SELECT id, name, email FROM users ORDER BY id ASC');
        echo json_encode($statement->fetchAll(), JSON_UNESCAPED_UNICODE);
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');

        if ($name === '' || $email === '') {
            http_response_code(422);
            echo json_encode(['error' => 'Nombre y email son requeridos.']);
            break;
        }

        $statement = $pdo->prepare('INSERT INTO users (name, email) VALUES (:name, :email)');
        $statement->bindValue(':name', $name);
        $statement->bindValue(':email', $email);
        $statement->execute();

        http_response_code(201);
        echo json_encode([
            'message' => 'Usuario creado exitosamente.',
            'id' => (int) $pdo->lastInsertId(),
        ]);
        break;

    default:
        http_response_code(405);
        header('Allow: GET, POST');
        echo json_encode(['error' => 'Método no permitido.']);
        break;
}
