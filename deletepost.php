<?php 
/*
session_start();
include 'env.php';
$stmt = $con->prepare("DELETE FROM posts WHERE id=?");
$stmt->bind_param('i',$id);
$delete = $stmt->execute();
if($delete){

    
}*/
/*session_start();
include 'env.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $con->prepare("DELETE FROM posts WHERE id=?");
    $stmt->bind_param('i', $id);
    $delete = $stmt->execute();

    if ($delete) {
        $_SESSION['delete'] = "Post deleted successfully!";
    } else {
        $_SESSION['delete'] = "Failed to delete post.";
    }

    header("Location: ../allpost.php");
    exit();
} else {
    $_SESSION['delete'] = "Invalid request!";
    header("Location: ../allpost.php");
    exit();
}
?> */
    session_start();
    include 'env.php';
    if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $querry = "DELETE FROM `posts` WHERE id='$id'";
    $delete = mysqli_query($con,$querry);
    if($delete){
        $_SESSION['delete'] = "Your post has been deleted successfully";
         } else {
        $_SESSION['delete'] = "Failed to delete post!";
    }
        header("Location:./allpost.php");
         exit();
    } else {
    $_SESSION['delete'] = "Invalid request!";
    header("Location: ../allpost.php");
    exit();
}

?>
