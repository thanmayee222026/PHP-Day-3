<?php 
session_start(); 
if(!isset($_SESSION['admin'])){ 
    header("Location: login.php"); 
    exit(); 
} 
include("db.php"); 
$result = mysqli_query($conn, "SELECT * FROM students"); 
?> 
<!DOCTYPE html> 
<html> 
    <head> 
        <title>View Students</title> 
        <meta name="viewport" content="width=device-width, initial-scale=1"> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> 
    </head> 
    <body> 
        <div class="container mt-5"> 
            <h2 class="mb-4">View Students</h2> 
            <div class="card shadow p-3"> 
                <table class="table table-bordered table-striped"> 
                    <thead class="table-dark"> 
                        <tr> 
                            <th>ID</th> 
                            <th>Name</th> 
                            <th>Email</th> 
                            <th>Course</th> 
                            <th width="150">Action</th> 
                        </tr> 
                    </thead> 
                    <tbody> 
<?php  
if(mysqli_num_rows($result) > 0){ 
while($row = mysqli_fetch_assoc($result)){ 
?> 
<tr> 
    <td><?php echo $row['id']; ?></td> 
    <td><?php echo $row['name']; ?></td> 
    <td><?php echo $row['email']; ?></td> 
    <td><?php echo $row['course']; ?></td> 
    <td> 
        <a href="edit_student.php?id=<?php echo $row['id']; ?>"  class="btn btn-sm btn-warning"> Edit </a> 
        <a href="delete_student.php?id=<?php echo $row['id']; ?>"  class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this student?');"> Delete </a> 
    </td> 
</tr> 
<?php  
} 
}else{ 
?> 
<tr> 
    <td colspan="5" class="text-center">No Students Found</td> 
</tr> 
<?php 
} 
?> 
</tbody> 
</table> 
</div> 
</div> 
</body> 
</html> 