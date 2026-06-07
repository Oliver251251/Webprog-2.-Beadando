<?php
require_once 'config.php';

$pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER);

//Thread
function getAllThreadsInfo()
{
    global $pdo;

    $sql = "
        SELECT 
            s.name AS section_name,
            t.id AS thread_id,
            t.name AS thread_name,
            t.created_at AS thread_created_at,
            t.author_name AS thread_author_name,
            t.is_archived,
            t.section_id,
            COUNT(c.id) AS comment_count,
            MAX(c.created_at) AS last_comment_date,
            (SELECT author_name FROM comment WHERE thread_id = t.id ORDER BY created_at DESC LIMIT 1) AS last_comment_author
        FROM thread t
        JOIN section s ON t.section_id = s.id
        LEFT JOIN comment c ON t.id = c.thread_id
        GROUP BY t.id
        ORDER BY
        is_archived ASC,
        last_comment_date DESC
    ";

    $stmt = $pdo->query($sql);
    $threads = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $grouped = [];
    foreach ($threads as $row) {
        $grouped[$row['section_name']][] = $row;
    }

    return $grouped;
}

function getReviews($movieId)
{
    global $pdo;

    $result = [];

    $stmt = $pdo->prepare("SELECT title FROM movies WHERE id = :movie_id");
    $stmt->execute(['movie_id' => $movieId]);
    $result['title'] = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT rating, comment, created_at FROM reviews WHERE movie_id = :movie_id");
    $stmt->execute(['movie_id' => $movieId]);
    $result['reviews'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $result;
}

function getLatestThreads()
{
    global $pdo;

    $stmt = $pdo->query("
        SELECT
            thread.id AS thread_id,
            thread.name AS thread_name,
            thread.section_id,
            comment.author_name
        FROM thread
        LEFT JOIN comment
            ON comment.thread_id = thread.id
        ORDER BY thread.created_at DESC
        LIMIT 5
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function selectThreadById($id)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM thread WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function archiveThread($id)
{
    global $pdo;

    $stmt = $pdo->prepare("UPDATE thread SET is_archived = 1 WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->rowCount();
}

function createThread($sectionId, $threadName, $author, $text)
{
    global $pdo;

    $stmt = $pdo->prepare("
        INSERT INTO thread
        (
            section_id,
            name,
            author_name,
            content,
            created_at
        )
        VALUES
        (
            :section_id,
            :name,
            :author_name,
            :content,
            NOW()
        )
    ");

    $stmt->execute([
        'section_id' => $sectionId,
        'name' => $threadName,
        'author_name' => $author,
        'content' => $text,
    ]);
}

//Section
function selectSectionById($id)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM section WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//Comment
function selectCommentsByThread($id)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM comment WHERE thread_id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function createComment($threadId, $author, $text)
{
    global $pdo;

    $stmt = $pdo->prepare("
        INSERT INTO comment
        (
            thread_id,
            author_name,
            content,
            created_at
        )
        VALUES
        (
            :thread_id,
            :author_name,
            :content,
            NOW()
        )
    ");

    $stmt->execute([
        'thread_id' => $threadId,
        'author_name' => $author,
        'content' => $text
    ]);
}

function deleteComment($commentId)
{
    global $pdo;

    $stmt = $pdo->prepare("DELETE FROM comment WHERE id = :id");

    return $stmt->execute([
        'id' => $commentId
    ]);
}