<?php

require_once 'Private/config.php';
require_once 'Private/db.php';

$mode = $_GET['mode'] ?? 'thread';
$sectionId = $_GET['section'] ?? 0;
$section = selectSectionById($sectionId);
$title = '';

if ($mode === 'thread') {

    $title = "Új Thread";
    $nav = "/ " . $section['name'] . " / " . $title;

} else {

    $threadId = $_GET['thread'] ?? 0;

    $thread = selectThreadById($threadId);

    $title = "Hozzászólás";
    $nav = "/ " . $section['name'] . " / " . $thread['name'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $text = trim($_POST['text']);

    if ($name === '') {
        $name = 'Anonym';
    }

    if ($mode === 'thread') {

        $threadName = trim($_POST['thread_name']);

        if ($threadName !== '' && $text !== '') {

            createThread(
                $sectionId,
                $threadName,
                $name,
                $text
            );

            header('Location: index.php');
            exit;
        }

    } else {

        if ($text !== '') {

            createComment($threadId, $name, $text);

            header("Location: thread.php?section=" . $sectionId . "&thread=" . $threadId);
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/editor.css">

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
    <main>

        <div class="container-lg">

            <div class="form-wrapper">

                <?php if ($mode === 'thread'): ?>

                    <h1>
                        Új Thread
                    </h1>

                <?php else: ?>

                    <h1>
                        Hozzászólás
                    </h1>

                <?php endif; ?>

                <form method="POST">

                    <?php if ($mode === 'thread'): ?>

                        <div class="mb-3">

                            <label class="form-label">
                                Thread neve
                            </label>

                            <input type="text" name="thread_name" class="form-control" required>

                        </div>

                    <?php endif; ?>

                    <div class="mb-3">

                        <label class="form-label">
                            Név
                        </label>

                        <input type="text" name="name" class="form-control">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Szöveg
                        </label>

                        <textarea class="form-control" name="text" rows="10" required></textarea>

                    </div>

                    <div class="text-end">

                        <button type="submit" class="btn btn-primary">

                            Elküldés

                        </button>

                    </div>

                </form>

            </div>

        </div>
    </main>
</body>

</html>