<?php

require_once 'config.php';

$pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER);

//students
function selectStudents($year = null)
{
    global $pdo;

    $query = "SELECT * FROM students";

    if ($year) {
        $query .= " WHERE year = :year";
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($year ? ['year' => $year] : []);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function selectStudentById($id)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT s.id, s.name, s.year, GROUP_CONCAT(g.grade) AS grades FROM students s
    INNER JOIN grades g ON s.id = g.student_id
    WHERE s.id = :id
    GROUP BY s.id, s.name, s.year;");

    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function insertStudent($data, $id = null)
{
    global $pdo;

    $stmt = $pdo->prepare("INSERT INTO students (id, name, year) VALUES (:id, :name, :year)");
    $stmt->execute(array_merge(//spreadingel errort dobott, elvileg a php verzió miatt
        ['id' => $id ? $id : 'NULL'],
        $data
    ));
    return $pdo->lastInsertId();
}

function updateStudent($id, $data)
{
    global $pdo;

    $stmt = $pdo->prepare("UPDATE students SET name = :name, year = :year WHERE id = :id");
    $stmt->execute(array_merge(//spreadingel errort dobott, elvileg a php verzió miatt
        ['id' => $id],
        $data
    ));
    return $stmt->rowCount();
}

//grades
function selectGrades($student_id = null)
{
    global $pdo;

    $query = "SELECT * FROM grades";

    if ($student_id) {
        $query .= " WHERE student_id = :student_id";
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($student_id ? ['student_id' => $student_id] : []);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function insertGrade($data, $id = null)
{
    global $pdo;

    $stmt = $pdo->prepare("INSERT INTO grades (id, subject_id, student_id, grade) VALUES (NULL, :subject_id, :student_id, :grade)");
    $stmt->execute(array_merge(
        $data
    ));
    return $pdo->lastInsertId();
}

function dbDeleteGrade($id)
{
    global $pdo;

    $stmt = $pdo->prepare("DELETE FROM grades WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->rowCount();
}
