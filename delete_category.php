<?php
	include 'auth.php';
// delete_category.php

include 'inc/db.php'; // DB connection

if(isset($_GET['id'])){
    $id = intval($_GET['id']); // sanitize id

    // Delete query
    $sql = "DELETE FROM category WHERE id=$id";
    if($conn->query($sql)){
        // Success
        header("Location: category.php?msg=".urlencode("Category deleted successfully!"));
        exit();
    } else {
        // Error
        header("Location: category.php?msg=".urlencode("Something went wrong!"));
        exit();
    }
} else {
    // No id provided
    header("Location: category.php");
    exit();
}
?>