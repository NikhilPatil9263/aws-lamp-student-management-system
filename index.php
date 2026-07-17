<?php
include 'db.php';

$search = "";

if(isset($_GET['search']))
{
    $search = trim($_GET['search']);

    $stmt = $conn->prepare("SELECT * FROM students WHERE name LIKE ? OR course LIKE ? ORDER BY id DESC");

    $like = "%".$search."%";

    $stmt->bind_param("ss",$like,$like);

    $stmt->execute();

    $result = $stmt->get_result();
}
else
{
    $result = $conn->query("SELECT * FROM students ORDER BY id DESC");
}

$totalStudents = $conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc();

$totalCourses = $conn->query("SELECT COUNT(DISTINCT course) AS total FROM students")->fetch_assoc();

$latestStudent = $conn->query("SELECT name FROM students ORDER BY id DESC LIMIT 1");

$latest = "No Students";

if($latestStudent->num_rows > 0)
{
    $latest = $latestStudent->fetch_assoc()['name'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>AWS Student Management Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">

<div class="container">

<a class="navbar-brand fw-bold" href="#">

<i class="bi bi-mortarboard-fill"></i>

Student Management Dashboard

</a>

<span class="text-white">

AWS LAMP Stack Project

</span>

</div>

</nav>

<div class="container py-5">

<div class="text-center mb-5">

<h2 class="fw-bold">

Student Management System

</h2>

<p class="text-muted">

Hosted on Amazon EC2 • Apache • PHP • MySQL

</p>

</div>

<?php

if(isset($_GET['success']))
{

if($_GET['success']=="added")
{
echo '<div class="alert alert-success">Student added successfully.</div>';
}

if($_GET['success']=="updated")
{
echo '<div class="alert alert-primary">Student updated successfully.</div>';
}

if($_GET['success']=="deleted")
{
echo '<div class="alert alert-danger">Student deleted successfully.</div>';
}

}

?>

<div class="row g-4 mb-5">

<div class="col-md-4">

<div class="card shadow-sm border-0 h-100">

<div class="card-body text-center">

<i class="bi bi-people-fill fs-1 text-primary"></i>

<h6 class="mt-3">

Total Students

</h6>

<h2 class="fw-bold text-primary">

<?php echo $totalStudents['total']; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow-sm border-0 h-100">

<div class="card-body text-center">

<i class="bi bi-journal-bookmark-fill fs-1 text-success"></i>

<h6 class="mt-3">

Courses

</h6>

<h2 class="fw-bold text-success">

<?php echo $totalCourses['total']; ?>

</h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow-sm border-0 h-100">

<div class="card-body text-center">

<i class="bi bi-person-circle fs-1 text-danger"></i>

<h6 class="mt-3">

Latest Student

</h6>

<h4 class="fw-bold text-danger">

<?php echo htmlspecialchars($latest); ?>

</h4>

</div>

</div>

</div>

</div>

<div class="card shadow border-0">

<div class="card-body">

<div class="row align-items-center mb-4">

<div class="col-lg-3">

<h4 class="fw-bold mb-0">

Student Records

</h4>

</div>

<div class="col-lg-6">

<form method="GET">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by student name or course..."
value="<?php echo htmlspecialchars($search); ?>">

<button class="btn btn-dark" type="submit">

<i class="bi bi-search"></i>

Search

</button>

<a href="index.php" class="btn btn-outline-secondary">

Reset

</a>

</div>

</form>

</div>

<div class="col-lg-3 text-end">

<a href="add.php" class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Add Student

</a>

</div>

</div>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Course</th>

<th>Phone</th>

<th width="180">

Action

</th>

</tr>

</thead>

<tbody>

<?php

if($result->num_rows > 0)
{

while($row = $result->fetch_assoc())
{

?>

<tr>

<td>

<?php echo $row['id']; ?>

</td>

<td>

<strong>

<?php echo htmlspecialchars($row['name']); ?>

</strong>

</td>

<td>

<?php echo htmlspecialchars($row['email']); ?>

</td>

<td>

<span class="badge bg-success">

<?php echo htmlspecialchars($row['course']); ?>

</span>

</td>

<td>

<?php echo htmlspecialchars($row['phone']); ?>

</td>

<td>

<a
href="edit.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</a>

<a
href="delete.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this student?')">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php

}

}

else

{

?>

<tr>

<td colspan="6" class="text-center py-5">

<h4 class="text-muted">

No Students Found

</h4>

<p class="text-muted">

Click on "Add Student" to create your first record.

</p>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

<div class="row mt-5">

<div class="col-md-4 mb-3">

<div class="card shadow-sm border-0 h-100">

<div class="card-body">

<h5>

<i class="bi bi-server text-primary"></i>

Project Details

</h5>

<hr>

<p>

<strong>Project</strong><br>

Student Management System

</p>

<p>

<strong>Hosting</strong><br>

Amazon EC2

</p>

<p>

<strong>Server</strong><br>

Apache2

</p>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card shadow-sm border-0 h-100">

<div class="card-body">

<h5>

<i class="bi bi-code-slash text-success"></i>

Technology

</h5>

<hr>

<ul class="list-group list-group-flush">

<li class="list-group-item">

PHP 8

</li>

<li class="list-group-item">

MySQL

</li>

<li class="list-group-item">

Bootstrap 5

</li>

<li class="list-group-item">

HTML5 & CSS3

</li>

</ul>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card shadow-sm border-0 h-100">

<div class="card-body">

<h5>

<i class="bi bi-cloud-fill text-warning"></i>

AWS Services

</h5>

<hr>

<ul class="list-group list-group-flush">

<li class="list-group-item">

Amazon EC2

</li>

<li class="list-group-item">

Ubuntu Linux

</li>

<li class="list-group-item">

Apache Web Server

</li>

<li class="list-group-item">

Security Groups

</li>

</ul>

</div>

</div>

</div>

</div>

</div>

<footer class="bg-dark text-white mt-5">

<div class="container py-4 text-center">

<h5>

🎓 Student Management System

</h5>

<p class="mb-1">

Hosted on

<strong>Amazon EC2</strong>

</p>

<p class="mb-1">

Apache • PHP • MySQL • Bootstrap 5

</p>

<p class="text-secondary">

Developed by

<strong>Om Patil</strong>

</p>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>