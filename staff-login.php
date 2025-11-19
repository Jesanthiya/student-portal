<?php
session_start();
$conn = new mysqli("localhost","root","","student_portal");
if($conn->connect_error) die("DB connection error");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM staffs WHERE email='$email' AND password='$password' LIMIT 1";
    $res = $conn->query($sql);

    if($res && $res->num_rows === 1){
        $_SESSION['staff_email'] = $email;
        header("Location: staff-dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Email or Password'); window.location='staff-login.html';</script>";
    }
}
$conn->close();
?>

