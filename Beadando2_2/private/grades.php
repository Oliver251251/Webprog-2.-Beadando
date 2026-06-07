<?php

require_once 'config.php';
require_once 'db.php';

// GET /grades
function listGrades()
{
    header('Content-Type: application/json');
    $grades = selectGrades($_GET['student_id'] ?? null);
    echo json_encode($grades);
}

// POST /grades
function postGrades()
{
    header('Content-Type: application/json');
    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['subject_id']) || !isset($data['student_id']) || !isset($data['grade'])) {
        http_response_code(400);
        echo json_encode([
            'error' => 'Mind "subject_id", "student_id" és "grade" megadása kötelező',
        ]);
        return;
    }

    $grade = filter_var($data['grade'], FILTER_VALIDATE_INT);
    if ($grade === false || $grade < 1 || $grade > 5) {
        http_response_code(400);
        echo json_encode([
            'error' => 'A jegy 1 és 5 közötti egész szám kell, hogy legyen!',
        ]);
        return;
    }

    try {
        $id = insertGrade($data);
    } catch (PDOException $e) {

        http_response_code(400);

        echo json_encode([
            'error' => 'Nem létező tanuló vagy tantárgy.'
        ]);

        return;
    }
    echo json_encode([
        'id' => $id,
        'subject_id' => $data['subject_id'],
        'student_id' => $data['student_id'],
        'grade' => $data['grade']
    ]);
}

// DELETE /grades/:id
function deleteGrades($id)
{
    $result = dbDeleteGrade($id);
    if (!$result) {
        http_response_code(404);
    } else {
        http_response_code(204);
    }
}

?>