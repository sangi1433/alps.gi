<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include "../config.php";

// Total Enquiries
$enquiry = mysqli_query($conn,"SELECT COUNT(*) AS total FROM enquiry");
$enquiry_count = mysqli_fetch_assoc($enquiry)['total'];

// Total Students
$student = mysqli_query($conn,"SELECT COUNT(*) AS total FROM students");
$student_count = mysqli_fetch_assoc($student)['total'];

// Total Courses
$course = mysqli_query($conn,"SELECT COUNT(*) AS total FROM courses");
$course_count = mysqli_fetch_assoc($course)['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fb;
}

.sidebar{
    height:100vh;
    background:#0d6efd;
    color:white;
    padding:20px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    border-radius:8px;
    margin-bottom:8px;
}

.sidebar a:hover{
    background:white;
    color:#0d6efd;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.card i{
    font-size:45px;
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 sidebar">

<h3>ALPS Admin</h3>
<hr>

<a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>

<a href="enquiries.php"><i class="bi bi-envelope"></i> Enquiries</a>

<a href="students.php"><i class="bi bi-people"></i> Students</a>

<a href="courses.php"><i class="bi bi-book"></i> Courses</a>

<a href="gallery.php"><i class="bi bi-images"></i> Gallery</a>

<a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>

</div>

<div class="col-md-10 p-4">

<h2>Welcome, <?php echo $_SESSION['admin']; ?></h2>

<hr>

<div class="row">

<div class="col-md-4 mb-4">

<div class="card p-4 text-center">

<i class="bi bi-envelope-fill text-primary"></i>

<h1><?php echo $enquiry_count; ?></h1>

<h5>Total Enquiries</h5>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card p-4 text-center">

<i class="bi bi-people-fill text-success"></i>

<h1><?php echo $student_count; ?></h1>

<h5>Total Students</h5>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card p-4 text-center">

<i class="bi bi-book-fill text-warning"></i>

<h1><?php echo $course_count; ?></h1>

<h5>Total Courses</h5>

</div>

</div>

</div>

</div>

</div>

</div>

</body>

</html>