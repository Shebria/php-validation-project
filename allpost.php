
     
<?php
session_start();
    include_once 'navbar.php';
    include 'env.php';

    $querry = "SELECT * FROM posts WHERE 1";
    $select = mysqli_query($con, $querry);

    $posts = mysqli_fetch_all($select,1);
    // echo "<pre>";
    // print_r($posts);
    // echo "</pre>";
    // exit();
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Post</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
   <div class="card col-md-8 mx-auto mt-3">
    <?php
        if(isset($_SESSION['update_success'])){
            
            ?>
            <div class="alert alert-warning fw-bold">
                <?=$_SESSION['update_success']?>
            </div>

<?php
        }
    ?>

<?php
        if(isset($_SESSION['delete'])){
            
            ?>
            <div class="alert alert-danger fw-bold">
                <?=$_SESSION['delete']?>
            </div>

<?php
        }
    ?>
   <div class="card-header">
    All Post
   </div>

   <div class="card-body">
   <table class="table table-striped table-bordered table-dark">
       <thead>
       <tr>
            <th>SL</th>
            <th>Name</th>
            <th>Email</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
       </thead>
       <tbody>

        <?php
            foreach($posts as $key=>$post){?>

           
                <tr>
                <td>
                   <?=++$key?>
                </td>
                <td> <?=$post['name']?></td>
                <td> <?=$post['email']?></td>
                <td> 
                    <?php
                        if(strlen($post['des'])>30){
                           echo substr($post['des'],0,20)."...";
                        }else{
                           echo $post['des']; 
                        }
                    ?>



                </td>
                <td>
                <div class="btn-group">
                        <a href="./showinfo.php?id=<?=$post['id']?>" class="btn btn-sm btn-primary">Show</a>
                        <a href="./editpost.php?id=<?=$post['id']?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="./deletepost.php?id=<?=$post['id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this post?')"
           >Delete</a>
                    </div>
                </td>
            </tr>

        <?php
            }
        
        ?>

       
       </tbody>
    </table>
   </div>
   </div>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
    session_unset();

?>