<?php

require_once 'config.php';
require_once 'db.php';

// GET /students
function listStudents()
{
    header('Content-Type: application/json');
    $students = selectStudents($_GET['year'] ?? null);
    echo json_encode($students);
}

// GET /students/:id
function getStudentById($id)
{
    header('Content-Type: application/json');
    $student = selectStudentById($id);

    if ($student) {
        echo json_encode(['id' => $student['id'], 'name' => $student['name'], 'year' => $student['year'], 'grade' => $student['grades']]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'A tanuló nem létezik']);
    }
}

// PUT /students/:id
function putStudent($id)
{
    header('Content-Type: application/json');
    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['name']) || !isset($data['year'])) {
        http_response_code(400);
        echo json_encode([
            'error' => 'a "név" és "year" kötelező',
        ]);
        return;
    }

    $result = updateStudent($id, $data);
    if (!$result) {
        insertStudent($data, $id);
        http_response_code(204);
        echo json_encode([
            'id' => $id,
            'name' => $data['name'],
            'year' => $data['year'],
        ]);
    } else {
        http_response_code(204);
        echo json_encode([
            'id' => $id,
            'name' => $data['name'],
            'year' => $data['year'],
        ]);
    }
}
