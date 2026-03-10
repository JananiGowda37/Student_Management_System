<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include("db.php");
$studCount = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM students"));
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.sidebar{
    height:100vh;
    background:#343a40;
    padding-top:20px;
}
.sidebar a{
    display:block;
    color:white;
    padding:10px 20px;
    text-decoration:none;
}
.sidebar a:hover{
    background:#495057;
}
</style>
</head>
<body>
<div class="container-fluid">
<div class="row">
<!-- Sidebar -->
<div class="col-md-2 sidebar">
    <h4 class="text-white text-center">Student Dashboard</h4>
    <a href="add_student.php">Add Students</a>
    <a href="view_students.php">View Students</a>
    <a href="logout.php">Logout</a>
</div>
<div class="col-md-10 p-4">
<h2>Dashboard</h2>
<div class="row mt-4">
<div class="col-md-3">
<div class="card shadow p-3">
<h5>Total Students</h5>
<h3><?php echo $studCount; ?></h3>
</div>
</div>
</div>
</div>
</div>
</div>
</body>
</html>