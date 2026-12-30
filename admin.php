<?php
require_once "db.php";

$newsList = $pdo->query(
    "SELECT * FROM news ORDER BY created_at DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>News Admin Panel</h1>
    <a href="index.php">View Website</a>
</header>

<main>
    <a class="button" href="add.php">Add New Article</a>

    <?php foreach ($newsList as $news): ?>
        <div class="card">
            <h3><?= htmlspecialchars($news["title"]) ?></h3>
            <p><?= htmlspecialchars($news["category"]) ?></p>

            <a href="edit.php?id=<?= (int)$news["id"] ?>">Edit</a>

            <form action="delete.php" method="POST">
                <input type="hidden" name="id"
                       value="<?= (int)$news["id"] ?>">
                <button type="submit"
                        onclick="return confirm('Delete this article?')">
                    Delete
                </button>
            </form>
        </div>
    <?php endforeach; ?>
</main>

</body>
</html>