<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $language = $_POST['language'];
    $code_block = $_POST['code_block'];

    if (!empty($title) && !empty($code_block)) {
        $stmt = $conn->prepare("INSERT INTO snippets (title, language, code_block) VALUES (?, ?, ?)");
        $stmt->execute([$title, $language, $code_block]);
    }
}

header("Location: index.php");
exit;
?>