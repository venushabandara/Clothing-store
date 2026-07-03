<?php
require '../config.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$id=(int)($_POST['id']??0);$stmt=$pdo->prepare('DELETE FROM products WHERE id=?');$stmt->execute([$id]);$_SESSION['flash']='Product deleted.';}
header('Location: products.php');exit;
