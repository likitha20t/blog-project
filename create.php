<?php
session_start();
include "config.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<form method="POST">
    Title: <input type="text" name="title"><br>
    Content: <textarea name="content"></textarea><br>
    <button type="submit">Add</button>
</form>

<?php
if ($_POST) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $conn->query("INSERT INTO posts (title, content) VALUES ('$title', '$content')");
    header("Location: index.php");
}
?>