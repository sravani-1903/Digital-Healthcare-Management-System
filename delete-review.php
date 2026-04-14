<?php
session_start();
include('../include/config.php');   // IMPORTANT: ../ because file is inside admin

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    mysqli_query($con,"DELETE FROM reviews WHERE id='$id'");
}

header("Location: dashboard.php");
exit();
?>