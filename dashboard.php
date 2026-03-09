<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("db.php");
$postCount = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM students"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .sidebar {
    height: 100vh;
    background: #212529;
    padding-top: 20px;
}

.sidebar a {
    color: #ddd;
    display: block;
    padding: 10px 20px;
    text-decoration: none;
}

.sidebar a:hover {
    background: #343a40;
    color: #fff;
}
</style>
</head>
<body>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="sidebar col-md-2">
        <a href="add_student.php">Add Students</a><br>
        <a href="view_students.php">View Students</a><br>
        <a href="logout.php">Logout</a>
    </div>

    <!-- Content -->
    <div class="container-fluid p-4">
        <h2>Dashboard</h2>
            <div>
                <div class="card dashboard-card shadow p-3">
                    <h5>Total Students</h5>
                    <h3><?php echo $postCount;?></h3>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>