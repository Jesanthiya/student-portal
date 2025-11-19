<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

$id = $_SESSION['student_id'];
$sql = "SELECT * FROM students WHERE id=$id";
$result = $mysqli->query($sql);
$student = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f2f2f2; margin:0; padding:0;}
    .box { background:#fff; width:400px; margin:100px auto; padding:30px; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.1);}
    h2 { color:#d72638; }
    .detail { margin:10px 0; }
    img{border-radius:50%;}
    
    a { display:inline-block; margin-top:20px; text-decoration:none; padding:10px 20px; background:#d72638; color:#fff; border-radius:4px;}
  </style>
</head>
<body>
  <div class="box">
    <h2>Welcome <?php echo $student['name']; ?> 👋</h2>
    
   <div class="detail">
  <b >Profile Picture:</b> 
  <img src="uploads/<?php echo htmlspecialchars($student['photo']); ?>" alt="Profile Picture" width="150" height="150">

</div>

    <div class="detail"><b>Register No:</b> <?php echo $student['reg_no']; ?></div>
    <div class="detail"><b>DOB:</b> <?php echo $student['dob']; ?></div>
    <div class="detail"><b>Attendance:</b> <?php echo $student['attendance']; ?>%</div>
    <div class="detail">
  
<div class="detail"><b>Father Name:</b> <?php echo $student['father_name']; ?></div>
<div class="detail"><b>Mother Name:</b> <?php echo $student['mother_name']; ?></div>
<div class="detail"><b>Mail-Id:</b> <?php echo $student['email']; ?></div>
<div class="detail"><b>Mobile Number:</b> <?php echo $student['mobile_number']; ?></div>
<div class="detail"><b>Address:</b> <?php echo $student['address']; ?></div>
<div class="detail">
  <b>Marks:</b> 
 <a href="student-mark.html" style="font-size:13px; margin-left:10px; color:black; text-decoration:none;">
  Click here to view your previous sem marks
</a>

</div>










    <a href="logout.php">Logout</a>
  </div>
</body>
</html>
