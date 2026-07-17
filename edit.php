<?php
include 'db.php';

$id=$_GET['id'];

$stmt=$conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

$row=$stmt->get_result()->fetch_assoc();

if(isset($_POST['update']))
{

$name=$_POST['name'];
$email=$_POST['email'];
$course=$_POST['course'];
$phone=$_POST['phone'];

$stmt=$conn->prepare("UPDATE students SET name=?,email=?,course=?,phone=? WHERE id=?");

$stmt->bind_param("ssssi",$name,$email,$course,$phone,$id);

$stmt->execute();

header("Location:index.php?success=updated");

exit();

}
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Student</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Student</h3>

</div>

<div class="card-body">

<form method="POST" class="student-form">

<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
value="<?php echo $row['name'];?>"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
value="<?php echo $row['email'];?>"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Course</label>

<input
type="text"
name="course"
value="<?php echo $row['course'];?>"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
value="<?php echo $row['phone'];?>"
class="form-control"
required>

</div>

<button
class="btn btn-warning"
name="update">

Update Student

</button>

<a
href="index.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>

</html>