<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Snippet ID not specified.");
}

$id = $_GET['id'];
$sql = "DELETE FROM snippets WHERE id = $id";

if ($conn->query($sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "Error deleting snippet.";
}
?>