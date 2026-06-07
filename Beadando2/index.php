<?php
require_once __DIR__ . '/Private/db.php';

$threadsInfo = getAllThreadsInfo();
$latestThreads = getLatestThreads();
?>

<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Főoldal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/index.css">
</head>

<body>

    <header>
        <div class="d-flex align-items-center">
            <h1 class="ms-auto">Bernát Olivér</h1>
            <h5 class="ms-auto">HU7HQT</h5>
        </div>
    </header>

    <section id="hero"></section>

    <nav>
        <a href="index.php">Főoldal</a>
    </nav>

    <main class="container-fluid mt-3">

        <div class="row">

            <section class="col-lg-9">

                <?php if (empty($threadsInfo)): ?>

                    <p>Jelenleg nincsenek elérhető fórum témák.</p>

                <?php else: ?>

                    <?php
                    $collapseId = 0;
                    ?>

                    <?php foreach ($threadsInfo as $sectionName => $threads): ?>

                        <?php $collapseId++; ?>

                        <section class="forum-section mb-4">

                            <header class="section-header">

                                <h2>
                                    <?= htmlspecialchars($sectionName) ?>
                                </h2>

                                <div id="functions">

                                    <a href="editor.php?mode=thread&section=<?= $threads[0]['section_id'] ?>"
                                        class="btn btn-success btn-sm">
                                        +
                                    </a>

                                    <button class="btn btn-secondary btn-sm" data-bs-toggle="collapse"
                                        data-bs-target="#section<?= $collapseId ?>">
                                        ^
                                    </button>

                                </div>

                            </header>

                            <div class="collapse show" id="section<?= $collapseId ?>">

                                <table class="table table-bordered table-hover">

                                    <thead>

                                        <tr>
                                            <th>Thread név</th>
                                            <th>Létrehozva</th>
                                            <th>Utolsó komment</th>
                                            <th>Db</th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php foreach ($threads as $thread): ?>

                                            <tr class="<?= $thread['is_archived'] ? 'archived-thread' : '' ?>">

                                                <td>

                                                    <a
                                                        href="thread.php?section=<?= $thread['section_id'] ?>&thread=<?= $thread['thread_id'] ?>">
                                                        <?= htmlspecialchars($thread['thread_name']) ?>
                                                    </a>

                                                    <?php if ($thread['is_archived']): ?>
                                                        <br>
                                                        <small>
                                                            (Archivált)
                                                        </small>
                                                    <?php endif; ?>

                                                </td>

                                                <td>

                                                    <?= $thread['thread_created_at'] ?>

                                                    <br>

                                                    <small>

                                                        <?= htmlspecialchars($thread['thread_author_name']) ?>

                                                    </small>

                                                </td>

                                                <td>

                                                    <?= $thread['last_comment_date'] ?? 'Nincs hozzászólás' ?>

                                                    <br>

                                                    <small>

                                                        <?= htmlspecialchars($thread['last_comment_author'] ?? '-') ?>

                                                    </small>

                                                </td>

                                                <td>

                                                    <?= $thread['comment_count'] ?>

                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    </tbody>

                                </table>

                            </div>

                        </section>

                    <?php endforeach; ?>

                <?php endif; ?>

            </section>

            <aside class="col-lg-3">

                <section id="latestThreads">

                    <h3>Legújabbak</h3>

                    <ul class="list-unstyled">

                        <?php foreach ($latestThreads as $thread): ?>

                            <li class="latest-thread">

                                <a
                                    href="thread.php?section=<?= $thread['section_id'] ?>&thread=<?= $thread['thread_id'] ?>">
                                    <?= htmlspecialchars($thread['thread_name']) ?>
                                </a>

                                <br>

                                <small>
                                    <?= htmlspecialchars($thread['author_name']) ?>
                                </small>

                            </li>

                        <?php endforeach; ?>

                    </ul>

                </section>

            </aside>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>