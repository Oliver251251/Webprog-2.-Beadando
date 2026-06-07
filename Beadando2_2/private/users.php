<?php

require_once 'config.php';
require_once 'db.php';

function listUsers() {
    header('Content-Type: application/json');
    $users = selectUsers($_GET['name'] ?? null);
    echo json_encode($users);
}

function getUserById($id) {
    header('Content-Type: application/json');
    $user = selectUserById($id);

    if ($user) {
        echo json_encode(['id' => $user['id'], 'name' => $user['name']]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'A felhasználó nem létezik']);
    }
}

function postUser() {
    header('Content-Type: application/json');

    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['name'])) {
        http_response_code(400);
        echo json_encode(['error' => 'A "name" kötelező']);
        return;
    }

    $id = insertUser($data['name']);
    echo json_encode([
        'id' => $id,
        'name' => $data['name'],
    ]);
}
