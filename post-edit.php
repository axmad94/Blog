<?php

$title ='Post o\'zgartirish';
require'includes/header.php' ;
require'database.php';

$id = $_GET['id'] ;



$statement = $pdo->prepare("SELECT * FROM posts WHERE id =?");
$statement->execute([$id]);
$post = $statement->fetch();

if($_SERVER['REQUEST_METHOD']=='POST' && isset( $_POST['PUT'])){
$id = $_POST['id'];
$title = $_POST['title'];
$body = $_POST['body'];


$statement =$pdo->prepare("UPDATE posts SET title =:title , body =:body WHERE id = :id");
$statement->execute(
 [
   'title' => $title,
  'body' => $body,
  'id' => $id, 
 ]
);

$_SESSION['success'] = 'Post Muvaffaqqiyatli o\'zgartildi';

header('Location: blog.php');
exit;
}
?>

<div class="container py-4">
   

    <div class="p-5 mb-4 bg-light rounded-3">
  
<form class="mb-3"  method="POST" action="">

 <h1><?= $post['id'] ?></h1>
 <input type="hidden" name="PUT">
 <input type="hidden" name="id" value="<?= $post['id']   ?>">
  <labelclass="form-label">Sarlavxa</labelclass=>
  <input name="title" type="text" class="form-control" value="<?= $post['title']?>" >
  <label  class="form-label">Matn</label>
  <textarea name="body" type="text" class="form-control"  rows="3"><?= $post['body']  ?></textarea>
  <button class="btn btn-primary mt-5" type="submit">Saqlash</button>
</form>
      </div>
    </div>




<?php require 'includes/footer.php' ?>