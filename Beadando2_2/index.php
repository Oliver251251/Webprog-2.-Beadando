<?php

$requestMethod = $_SERVER['REQUEST_METHOD'];
$urlData = parse_url($_SERVER['REQUEST_URI']);
$requestUri = explode('/', trim($urlData['path'], '/'));

if (count($requestUri) < 3) {
    http_response_code(404);
    return;
}

require_once 'private/config.php';
require_once 'private/grades.php';
require_once 'private/students.php';

$headers = apache_request_headers();
if (!isset($headers['Authorization'])) {
    http_response_code(401);
    return;
}

$parts = explode(' ', $headers['Authorization']);
if (count($parts) < 2 || strtolower($parts[0]) !== 'bearer') {
    http_response_code(401);
    return;
}

if ($parts[1] !== API_KEY) {
    http_response_code(401);
    return;
}

switch ($requestUri[2]) {
    case 'subjects':
        if ($requestMethod === 'GET') {
            if (isset($requestUri[3])) {
                getUserById($requestUri[3]);
            } else {
                listUsers();
            }
        } elseif ($requestMethod === 'POST') {
            postUser();
        } else {
            http_response_code(405);
        }
        return;

    case 'students':
        if ($requestMethod === 'GET') {
            if (isset($requestUri[3])) {
                getStudentById($requestUri[3]);
            } else {
                listStudents();
            }
        } elseif ($requestMethod === 'POST') {
            postBook();
        } elseif ($requestMethod === 'PUT' && isset($requestUri[3])) {
            putStudent($requestUri[3]);
        } else {
            http_response_code(405);
        }
        return;

    case 'grades':
        if ($requestMethod === 'GET') {
            listGrades();
        } elseif ($requestMethod === 'POST') {
            postGrades();
        } elseif ($requestMethod === 'DELETE') {
            deleteGrades($requestUri[3]);
        } else {
            http_response_code(405);
        }
        return;

    default:
        http_response_code(404);
}
