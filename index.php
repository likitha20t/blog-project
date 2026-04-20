<?php
session_start();
include "config.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>
<a href="create.php">Add Post</a> | 
<a href="logout.php">Logout</a>
<hr>

<form method="GET">
<input type="text" name="search" placeholder="Search..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
<input type="submit" value="Search">
</form>

<?php
$limit = 3;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

if(isset($_GET['search'])){
    $search = $_GET['search'];

    $result = $conn->query("SELECT * FROM posts 
        WHERE title LIKE '%$search%' OR content LIKE '%$search%' 
        LIMIT $start, $limit");

    $total_result = $conn->query("SELECT COUNT(*) as total FROM posts 
        WHERE title LIKE '%$search%' OR content LIKE '%$search%'");

} else {

    $result = $conn->query("SELECT * FROM posts 
        LIMIT $start, $limit");

    $total_result = $conn->query("SELECT COUNT(*) as total FROM posts");
}

// debug (important)
if(!$result){
    die("Query Error: " . $conn->error);
}

while ($row = $result->fetch_assoc()) {
    echo "<h3>".$row['title']."</h3>";
    echo "<p>".$row['content']."</p>";
    echo "<a href='edit.php?id=".$row['id']."'>Edit</a> | ";
    echo "<a href='delete.php?id=".$row['id']."'>Delete</a><hr>";
}

$total_row = $total_result->fetch_assoc();
$total_pages = ceil($total_row['total'] / $limit);

for($i = 1; $i <= $total_pages; $i++){
    if(isset($_GET['search'])){
        echo "<a href='?page=".$i."&search=".$_GET['search']."'>".$i."</a> ";
    } else {
        echo "<a href='?page=".$i."'>".$i."</a> ";
    }
}
echo "<br><br>";
?>