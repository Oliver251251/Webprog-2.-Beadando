<?php

require_once 'config.php';

if (MOCK_DB) {
    require_once 'json/json_db.php';
} else {
    require_once 'db.php';
}

// GET /books
function listBooks() {
    header('Content-Type: application/json');
    $books = selectBooks();
    echo json_encode($books);
}

// POST /books
function postBook() {
    header('Content-Type: application/json');
    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['title']) || !isset($data['author'])) {
        http_response_code(400);
        echo json_encode([
            'error' => '"title" és "author" kötelező',
        ]);
        return;
    }

    $id = insertBook($data);
    echo json_encode([
        'id' => $id,
        'title' => $data['title'],
        'author' => $data['author'],
    ]);
}

// PUT /books/:id
function putBook($id) {
    header('Content-Type: application/json');
    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['title']) || !isset($data['author'])) {
        http_response_code(400);
        echo json_encode([
            'error' => '"title" és "author" kötelező',
        ]);
        return;
    }

    $result = updateBook($id, $data);
    if (!$result) {
        insertBook($data, $id);
        http_response_code(201); // CREATED
        echo json_encode([
            'id' => $id,
            'title' => $data['title'],
            'author' => $data['author'],
        ]);
    } else {
        http_response_code(200); // OK
        echo json_encode([
            'id' => $id,
            'title' => $data['title'],
            'author' => $data['author'],
        ]);
    }
}

// DELETE /books/:id
function deleteBook($id) {
    $result = dbDeleteBook($id);
    if (!$result) {
        http_response_code(404);
    } else {
        http_response_code(204); // NO CONTENT
    }
}
