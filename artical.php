<?php
require_once "db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(404);
    exit("Article not found.");
}

$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {
    http_response_code(404);
    exit("Article not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($news["title"]) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>Matinox News</h1>
    <a href="index.php">Home</a>
</header>

<main class="card">
    <span><?= htmlspecialchars($news["category"]) ?></span>
    <h2><?= htmlspecialchars($news["title"]) ?></h2>

    <p><?= nl2br(htmlspecialchars($news["content"])) ?></p>

    <small><?= htmlspecialchars($news["created_at"]) ?></small>
</main>

</body>
</html>