<?php
session_start();

// login check
if(empty($_SESSION['id']) || empty($_SESSION['email'])){
    header('Location: index.php');
    exit;
}

// admin role check
if($_SESSION['role'] != 1){
    echo "Access Denied! Only Admin allowed.";
    exit;
}
?>