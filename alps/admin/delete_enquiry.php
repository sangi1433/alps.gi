<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include "../config.php";

$id = intval($_GET['id']);

mysqli_query($conn,"DELETE FROM enquiry WHERE id='$id'");

header("Location: enquiries.php");
exit();
?>