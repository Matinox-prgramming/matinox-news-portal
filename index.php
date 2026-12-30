<?php
require_once "db.php";

$stmt = $pdo->query(
    "SELECT * FROM news ORDER BY created_at DESC"
);

$newsList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matinox News</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>Matinox News</h1>
    <p>Your Daily News Portal</p>
    <a href="admin.php">Admin Panel</a>
</header>

<main>
    <h2>Latest News</h2>

    <div class="news-container">
        <?php foreach ($newsList as $news): ?>
            <article class="news-card">
                <span>
                    <?= htmlspecialchars($news["category"]) ?>
                </span>

                <h3>
                    <?= htmlspecialchars($news["title"]) ?>
                </h3>

                <p>
                    <?= htmlspecialchars(
                        substr($news["content"], 0, 120)
                    ) ?>...
                </p>

                <a href="article.php?id=<?= (int)$news["id"] ?>">
                    Read More
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</main>

<footer>
    <p>Created by Matinox</p>
</footer>

</body>
</html>