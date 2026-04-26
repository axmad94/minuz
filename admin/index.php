<?php
include $_SERVER['DOCUMENT_ROOT']."db.php";
session_start();
if(isset($_GET['logout']))
{
    unset($_SESSION['user']);
}
if(isset($_POST['enter']))
{
    $login = mysqli_real_escape_string($conn,$_POST['login']);
    $password = mysqli_real_escape_string($conn,md5("dnsajkdas__".md5("sadas".$_POST['password'])));
    
    $check = mysqli_query($conn,"SELECT * FROM users WHERE login='$login' AND password='$password'");
    
    if(mysqli_num_rows($check)>0){
        $user = mysqli_fetch_assoc($check);
        $_SESSION['user']=$user['id'];
    }
    else {
        $error = 1;
    }
    
}


$page = 'login';
if($_SESSION['user']>0){
    $page = 'main';
}

include $_SERVER['DOCUMENT_ROOT']."/admin/pages/$page.php";
?>