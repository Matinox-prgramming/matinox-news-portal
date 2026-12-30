<?php
require_once "db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid article ID.");
}

$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {
    exit("Article not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title !== "" && $category !== "" && $content !== "") {
        $update = $pdo->prepare(
            "UPDATE news
             SET title = ?, category = ?, content = ?
             WHERE id = ?"
        );

        $update->execute([$title, $category, $content, $id]);

        header("Location: admin.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit News</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header><h1>Edit Article</h1></header>

<main class="card">
    <form method="POST">
        <input name="title"
               value="<?= htmlspecialchars($news["title"]) ?>"
               required>

        <input name="category"
               value="<?= htmlspecialchars($news["category"]) ?>"
               required>

        <textarea name="content" required><?= htmlspecialchars(
            $news["content"]
        ) ?></textarea>

        <button type="submit">Save Changes</button>
    </form>
</main>

</body>
</html>