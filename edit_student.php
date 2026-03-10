<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("db.php");

if(isset($_GET['id'])){
    $id=$_GET['id'];
    $result=mysqli_query($conn,"SELECT*FROM students WHERE id=$id");
    $student=mysqli_fetch_assoc($result);
}
if(isset($_POST['update'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $course=$_POST['course'];
    mysqli_query($conn,"UPDATE students
                SET name='$name',email='$email',course='$course'
                WHERE id=$id");
        header("Location:view_students.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../css/style.css" rel="stylesheet">
</head>
<body>
<div class="container-mt-5">
    <h2>Edit Student</h2>

    <div class="card shadow p-4 mt-3">
        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" value="<?php echo $student['name'];?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="text" name="email" value="<?php echo $student['email'];?>" class="form-control">
            </div>

            <div class="mb-3">
                <label>Course</label>
                  <input type="text" name="course" value="<?php echo $student['course'];?>" class="form-control">
            </div>

            <button type="submit" name="update" class="btn btn-primary">
                Update student
            </button>
        </form>
    </div>
</div>
</body>
</html>