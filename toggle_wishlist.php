<?php
session_start(); include "db.php";
if(!isset($_SESSION['user_id'])){header("Location: login.php");exit();}
$id=(int)($_GET['id']??0);
if($id>0){
 $stmt=mysqli_prepare($conn,"SELECT id FROM products WHERE id=?");mysqli_stmt_bind_param($stmt,"i",$id);mysqli_stmt_execute($stmt);
 if(mysqli_num_rows(mysqli_stmt_get_result($stmt))){$_SESSION['wishlist']=$_SESSION['wishlist']??[];if(isset($_SESSION['wishlist'][$id]))unset($_SESSION['wishlist'][$id]);else $_SESSION['wishlist'][$id]=1;}
}
header("Location: ".($_SERVER['HTTP_REFERER']??'products.php'));exit();
