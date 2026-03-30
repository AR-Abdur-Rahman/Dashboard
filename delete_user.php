<?php
include 'auth.php';
// delete_user.php

include 'inc/db.php'; // DB connection

if(isset($_GET['id'])){
    $id = intval($_GET['id']); // sanitize id

    // Delete query
    $sql = "DELETE FROM user WHERE id=$id";
    if($conn->query($sql)){
        // Success
        header("Location: all_user.php");
        exit();
    } else {
        // Error
        echo "Something went wrong!";
        exit();
    }
} else {
    // No id provided
    header("Location: all_user.php");
    exit();
}
?>