<?php
session_start();
include "config.php";

$id = $_GET['id'];

if ($_POST) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $conn->query("UPDATE posts SET title='$title', content='$content' WHERE id=$id");
    header("Location: index.php");
}

$result = $conn->query("SELECT * FROM posts WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST">
    Title: <input type="text" name="title" value="<?php echo $row['title']; ?>"><br>
    Content: <textarea name="content"><?php echo $row['content']; ?></textarea><br>
    <button type="submit">Update</button>
</form>