<?php 
session_start(); 
if(!isset($_SESSION['admin'])){ 
    header("Location: login.php"); 
    exit(); 
} 
include("db.php"); 

if(isset($_POST['add_student'])){ 
    $name = $_POST['name']; 
    $email = $_POST['email']; 
    $course = $_POST['course']; 
    $result = mysqli_query($conn, "INSERT INTO students (name,email, course)  
                         VALUES ('$name','$email','$course')"); 
    if($result){ 
        header("Location: view_students.php"); 
        exit(); 
    } 
} 
?> 
<!DOCTYPE html> 
<html> 
    <head> 
        <title>Add Student</title> 
        <meta name="viewport" content="width=device-width, initial-scale=1"> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"  rel="stylesheet"> 
    </head> 
    <body> 
        <div class="container mt-5"> 
            <h2>Add Student</h2> 
            <div class="card p-4 col-md-6"> 
                <form method="POST"> 
                    <div class="mb-3"> 
                        <label>Name</label> 
                        <input type="text" name="name" class="form-control" required> 
                    </div> 
                    <div class="mb-3"> 
                        <label>Email</label> 
                        <input type="email" name="email" class="form-control" required> 
                    </div> 
                    <div class="mb-3"> 
                        <label>Course</label> 
                        <select name="course" class="form-control" required> 
                            <option>Full Stack</option> 
                            <option>Data Science</option>
                            <option>Web Development</option>
                            <option>PCB</option>
                            <option>Data Analyst</option>
                        </select> 
                    </div> 
                    <button type="submit" name="add_student" class="btn btn-primary"> 
                        Add Student 
                    </button> 
                </form> 
            </div> 
        </div> 
    </body>
</html>