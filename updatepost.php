<?php
session_start();
include "env.php";

if (isset($_POST['update_btn'])) {
    $id    = $_POST['id'];
    $name  = userInput($_POST['name'] ?? '');
    $email = userInput($_POST['email'] ?? '');
    $des   = userInput($_POST['description'] ?? '');

    if (empty($name)) {
        $_SESSION['name_err'] = "Name field is required!";
        header("Location: editpost.php?id=$id");
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['email_err'] = "Invalid email address!";
        header("Location: editpost.php?id=$id");
        exit();
    }
    if (empty($des)) {
        $_SESSION['des_err'] = "Description field is required!";
        header("Location: editpost.php?id=$id");
        exit();
    }

    $stmt = $con->prepare("UPDATE posts SET name=?, email=?, des=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $des, $id);
    $update = $stmt->execute();

    if ($update) {
        $_SESSION['update_success'] = "Post updated successfully!";
    } else {
        $_SESSION['update_success'] = "Failed to update post!";
    }

    header("Location: allpost.php");
    exit();
} else {
    echo "Invalid Request!";
}

function userInput($data){
    $data = htmlspecialchars($data);
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}
?>
