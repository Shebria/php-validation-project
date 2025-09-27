<?php
session_start();
include_once 'navbar.php';
include 'env.php';

if (!isset($_GET['id'])) {
    echo "<h3 class='text-danger text-center mt-3'>Invalid Request!</h3>";
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM posts WHERE id='$id'";
$result = mysqli_query($con, $query);
$post = mysqli_fetch_assoc($result);

if (!$post) {
    echo "<h3 class='text-danger text-center mt-3'>Post Not Found!</h3>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="card col-md-6 mx-auto mt-3">
    <div class="card-header">
        Post Details
    </div>
    <div class="card-body">
        <h5><b>Name:</b> <?= htmlspecialchars($post['name']) ?></h5>
        <h6><b>Email:</b> <?= htmlspecialchars($post['email']) ?></h6>
        <p><b>Description:</b><br><?= nl2br(htmlspecialchars($post['des'])) ?></p>
        <a href="./allpost.php" class="btn btn-secondary mt-2">Back</a>
    </div>
</div>
</body>
</html>
