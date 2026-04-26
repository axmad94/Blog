<?php
$title ='poat sahifasi';
require'includes/header.php' ;
require 'database.php';

$id = $_GET['id'];


$statement = $pdo->prepare('SELECT * FROM posts WHERE id =?');
$statement->execute([$id]);
$post = $statement->fetch();

?>


<div class="col-lg-8 mx-auto p-4 py-md-5">
 

  <main>
   <p><?= $post['id'] ?></p>
    <h1><?= $post['title'] ?></h1>
    <p class="fs-5 col-md-8"><?= $post['body'] ?></p>

    <p><?= $post['created_at'] ?></p>

    

    <hr class="col-3 col-md-2 mb-5">

    
  </main>


<?php require 'includes/footer.php' ?>