<?php
//session_start();
//echo 'done';
//print_r($_GET);
//$btn = $_GET['btn'];
//if(isset($btn)){
    //$name = $_GET['name'];
    //$email = $_GET['email'];
    //echo "username: $name <br>";
   // echo"useemail: $email <br>";
    //echo "done";
    //if(empty($name)){
     //   $_SESSION['name_err'] = 'name filled is required';
      //  header(location:./index.php);
   // }
    //else {
      //  echo $name;
   // }
//}else {
   //// echo"not clicked";
//}
session_start();

if (isset($_POST['btn'])) {
    //$name  = userInput($_GET['name'] ?? '');
    //$email = userInput($_GET['email'] ?? '');
$name  = userInput($_POST['name'] ?? '');
$email = userInput($_POST['email'] ?? '');
$des   = userInput($_POST['description'] ?? '');

    if (empty($name)) {
        $_SESSION['name_err'] = 'Name field is required!!!!!!!!!!';
        header("Location: ./index.php");
        exit();
    } elseif(strlen($name)>10) {
        $_SESSION['name_err'] = "Name filled cant be more than 10 characters!!!!!!!!!!";
        header('location: ./index.php');
        //echo $name;
    }else{
       // include "./env.php";
        //$querry = "INSERT INTO posts(name, email) VALUES ('$name,$email)";
//$insert = mysqli_query($con,$querry);
include "./env.php";

$query = "INSERT INTO posts(name, email, des) VALUES ('$name', '$email', '$des')";
$insert = mysqli_query($con, $query);
if($insert){
    $_SESSION['SUCCESS'] ='YOUR POST HAS BEEN RECORDED';
    header('location:./index.php');
}
    }
}else {
    echo "not clicked";
}
//data sanitization
function userInput($data){
    $data = htmlspecialchars($data);
    $data = trim($data);
    $data = stripslashes($data);
return $data;
}
?>