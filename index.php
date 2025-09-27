<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Form</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
     <?php include "./navbar.php"; ?>
       <div class="container mt-5">
    <h1 class="text-center">Welcome to My Website 🎉</h1>

  </div>
    <!--<form action=""  method ="GET">-->
        <div class="card col-md-6 mx-auto">
           <?php 
           if(isset($_SESSION['SUCCESS'])){?>
<div class="alert alert-warning alert-dismissible fade show" role="alert">
  <strong>Success!!</strong> <?= $_SESSION['SUCCESS'] ?>

  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
          <?php 
        } 
        ?>
        <div class="card-header">
           Form
</div>
        <div class="card-body">
            <form action="./storedata.php"  method ="POST">
<form action="">
    <label for="">Name</label>
    <input type="text" class= "form-control mb-2" name="name"><br><br>
      <p class="text-danger">
    <?php
    if(isset($_SESSION['name_err'])){
        echo $_SESSION['name_err'];
    }
    ?>
    </p>

     <label for="">Email</label>
    <input type="email" class= "form-control mb-2" name="email"><br><br>

       <p class="text-danger">
            <?php
               if(isset($_SESSION['email_err'])){
                echo $_SESSION['email_err'];
               }
            ?>
           </p>
             <label for="">Post Description</label><span class="text-danger">*</span>
           <textarea name="description" class="form-control mt-2"></textarea>
           <p class="text-danger">
            <?php
               if(isset($_SESSION['des_err'])){
                echo $_SESSION['des_err'];
               }
            ?>
           </p>
                  <input type="submit" value= "send" class= "btn btn-success w-100"  name="btn"><br><br>
</form>
</div>
</body>
</html>
<?php
//$item = ['item1', 'item2', ['subitem1', 'subitem2', ['subitem1.1', 'subitem1.2']]];
// var_dump($items);
//echo "<pre>";
//print_r($item);
//echo "</pre>";
//echo 'hello php';
//echo $
//$infos = ['plang'=> 'PHP', 'version'=>'8.1.2'];
//foreach($infos as $key=>$info) {
    
//echo "<h2>$info. <br> </h2>";
//echo "<h4>Key : $key<br></h4>";
//}
//<form action=""_method=

session_unset();

?>