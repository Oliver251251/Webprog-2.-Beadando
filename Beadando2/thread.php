<?php
require_once 'Private/config.php';
require_once 'Private/db.php';

$requestMethod = $_SERVER['REQUEST_METHOD'];
$urlData = parse_url($_SERVER['REQUEST_URI']);
$thread = null;
$comments = null;
$threadId = $_GET['thread'] ?? 0;
$sectionId = $_GET['section'] ?? 0;
$nav = "";

if ($requestMethod === 'GET') {

    $thread = selectThreadById($threadId);
    $comments = selectCommentsByThread($threadId);
    $section = selectSectionById($sectionId);
    $nav = "/ " . $section['name'] . " / " . $thread['name'];

}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['delete_comment'])) {
        deleteComment($_POST['comment_id']);
    } else {
        archiveThread($threadId);
    }

    header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <title><?= $thread['name'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/thread.css">
    <script src="js/thread.js"></script>
</head>

<body>

    <header>
        <div class="d-flex align-items-center">
            <h1 class="ms-auto">Bernát Olivér</h1>
            <h5 class="ms-auto">HU7HQT</h5>
        </div>
    </header>

    <section class="d-flex" id="hero"></section>

    <nav>
        <a href="index.php">Főoldal</a>
        <?= $nav ?>
    </nav>

    <div class="container">

        <!-- Thread -->
        <div class="post-box">

            <div class="d-flex justify-content-between align-items-center">

                <h4><?= $thread['name'] ?></h4>

                <div>

                    <button class="btn btn-sm btn-secondary" onclick="SharePost(window.location.href)">
                        Megosztás
                    </button>

                    <?php if (!$thread['is_archived']): ?>
                        <form id="form" method="POST">
                            <input type="hidden" name="comment_id" value="5">
                            <button class="btn btn-sm btn-warning" type="submit">
                                Archiválás
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if ($thread['is_archived']): ?>
                        <form id="form" method="POST">
                            <input type="hidden" name="comment_id" value="5">
                            <button class="btn btn-sm btn-warning" type="submit" disabled>
                                Archiválás
                            </button>
                        </form>
                    <?php endif; ?>
                </div>

            </div>

            <hr>

            <p>
                <?= nl2br($thread['content']) ?>
            </p>

            <div class="date">
                <?= $thread['created_at'] ?>
            </div>

        </div>

        <!-- Kommentek -->
        <?php foreach ($comments as $comment): ?>

            <div class="comment-box" id=<?= $comment['id'] ?>>

                <div class="row">

                    <div class="col-md-2 fw-bold">

                        <?= $comment['author_name'] ?>

                    </div>

                    <div class="col-md-10">

                        <div class="d-flex justify-content-between">

                            <strong>Hozzászólás</strong>

                            <div>

                                <button class="btn btn-sm btn-secondary"
                                    onclick="ShareComment(window.location.href, <?= $comment['id'] ?>)">
                                    Megosztás
                                </button>

                                <?php if (!$thread['is_archived']): ?>
                                    <form method="POST" class="d-inline">

                                        <input type="hidden" name="comment_id" value="<?= $comment['id'] ?>">

                                        <button type="submit" name="delete_comment" class="btn btn-sm btn-danger">
                                            Törlés
                                        </button>

                                    </form>
                                <?php endif; ?>

                            </div>

                        </div>

                        <hr>

                        <p>
                            <?= $comment['content'] ?>
                        </p>

                        <div class="date">
                            <?= $comment['created_at'] ?>
                        </div>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

        <?php if (!$thread['is_archived']): ?>

            <div class="text-end mb-5">

                <a href="editor.php?mode=comment&section=<?= $thread['section_id'] ?>&thread=<?= $thread['id'] ?>"
                    class="btn btn-primary">
                    Hozzászólás
                </a>

            </div>

        <?php endif; ?>

    </div>
</body>

</html>