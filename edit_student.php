<?php 
session_start(); 
if(!isset($_SESSION['admin'])){ 
    header("Location: login.php"); 
    exit(); 
} 
include("db.php"); 
if(isset($_GET['id'])){ 
    $id = $_GET['id']; 
    $result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id"); 
    $student = mysqli_fetch_assoc($result); 
} 
if(isset($_POST['update'])){ 
    $name = $_POST['name']; 
    $email = $_POST['email']; 
    $course = $_POST['course']; 
    mysqli_query($conn, "UPDATE students  
                         SET name='$name', email='$email', course='$course'  
                         WHERE id=$id"); 
    header("Location: view_students.php"); 
} 
?> 
<!DOCTYPE html> 
<html> 
    <head> 
        <title>Edit Student</title> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"  rel="stylesheet"> 
    </head> 
    <body> 
        <div class="container mt-5"> 
            <h2>Edit Student</h2> 
            <div class="card p-4 col-md-6"> 
                <form method="POST"> 
                    <div class="mb-3"> 
                        <label>Name</label> 
                        <input type="text" name="name" value="<?php echo $student['name']; ?>" class="form-control"> 
                    </div> 
                    <div class="mb-3"> 
                        <label>Email</label> 
                        <input type="email" name="email" value="<?php echo $student['email']; ?>" class="form-control"> 
                    </div> 
                    <div class="mb-3"> 
                        <label>Course</label> 
                        <input type="text" name="course" value="<?php echo $student['course']; ?>" class="form-control"> 
                    </div>
                    <button type="submit" name="update" class="btn btn-primary">Update Student</button> 
                </form> 
            </div> 
        </div> 
    </body> 
</html> 