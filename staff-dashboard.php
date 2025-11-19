<?php
session_start();
if (!isset($_SESSION['staff_email'])) {
    header("Location: staff-login.html");
    exit;
}

require 'db.php'; // mysqli connection

$email = $_SESSION['staff_email'];
$sql = "SELECT * FROM staffs WHERE email='$email' LIMIT 1";
$result = $mysqli->query($sql);
$staff = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Staff Dashboard</title>
<style>
    body { font-family: Arial, sans-serif; background: linear-gradient(to right, #2193b0, #6dd5ed); margin:0; padding:0;}
    .container { max-width:700px; margin:50px auto; background:#fff; border-radius:10px; padding:25px 30px; box-shadow:0 4px 15px rgba(0,0,0,0.2);}
    h2 { text-align:center; color:#2193b0; margin-bottom:20px;}
    .profile-pic { text-align:center; margin-bottom:20px;}
    .profile-pic img { width:180px; height:180px; border-radius:50%; border:3px solid #2193b0; object-fit:cover;}
    table { width:100%; border-collapse: collapse; margin-bottom:20px;}
    td { padding:10px; border-bottom:1px solid #ccc;}
    td.label { font-weight:bold; width:40%; color:#2193b0;}
    td.value { width:60%;}
    .btn { display:inline-block; padding:10px 20px; text-decoration:none; color:#fff; background:#2193b0; border-radius:5px; margin-top:10px;}
    .btn:hover { background:#1a78a0; }
    .toggle-btn { background:#1a78a0; margin-bottom:15px; }
    #schedule { display:none; margin-top:10px;}
    #schedule table { width:100%; border:1px solid #2193b0;}
    #schedule th, #schedule td { border:1px solid #2193b0; padding:8px; text-align:center;}
    #schedule th { background:#2193b0; color:#fff;}
</style>
<script>
function toggleSchedule() {
    var x = document.getElementById("schedule");
    if(x.style.display==="none") x.style.display="block";
    else x.style.display="none";
}
</script>
</head>
<body>
<div class="container">
    <h2>Welcome <?php echo htmlspecialchars($staff['name']); ?> 👋</h2>

<div class="profile-pic">
    <?php if($staff['photo'] && file_exists('uploads/'.$staff['photo'])): ?>
        <img src="uploads/<?php echo htmlspecialchars($staff['photo']); ?>" alt="Profile Picture">
    <?php else: ?>
        <img src="https://via.placeholder.com/180.png?text=No+Photo" alt="No Photo">
    <?php endif; ?>
</div>


    <table>
    <tr><td class="label">Staff ID</td><td class="value"><?php echo htmlspecialchars($staff['staff_code']); ?></td></tr>
    <tr><td class="label">Name</td><td class="value"><?php echo htmlspecialchars($staff['name']); ?></td></tr>
    <tr><td class="label">Department</td><td class="value"><?php echo htmlspecialchars($staff['department']); ?></td></tr>
    <tr><td class="label">Qualification</td><td class="value"><?php echo htmlspecialchars($staff['qualification']); ?></td></tr>
    <tr><td class="label">Designation</td><td class="value"><?php echo htmlspecialchars($staff['designation']); ?></td></tr>
    <tr><td class="label">Experience</td><td class="value"><?php echo htmlspecialchars($staff['experience']); ?></td></tr>
    <tr><td class="label">Subjects</td><td class="value"><?php echo htmlspecialchars($staff['subjects']); ?></td></tr>

    <!-- Attendance row add panniruken -->
    <tr><td class="label">Attendance</td>
        <td class="value">
            <?php 
                if (!empty($staff['attendance'])) {
                    echo htmlspecialchars($staff['attendance']) . "%";  
                } else {
                    echo "N/A";  // value illa na
                }
            ?>
        </td>
    </tr>

    <tr><td class="label">Email</td><td class="value"><?php echo htmlspecialchars($staff['email']); ?></td></tr>
    <tr><td class="label">Phone</td><td class="value"><?php echo htmlspecialchars($staff['contact_no']); ?></td></tr>
    <tr><td class="label">Office No</td><td class="value"><?php echo htmlspecialchars($staff['office_no']); ?></td></tr>
</table>


    <a class="btn toggle-btn" onclick="toggleSchedule()">Click here to view Schedule</a>

    <div id="schedule">
        <table>
            <tr>
                <th>Time</th>
                <th>Monday</th>
                <th>Tuesday</th>
                <th>Wednesday</th>
                <th>Thursday</th>
                <th>Friday</th>
            </tr>
            <tr>
                <td>09:00-10:00</td>
                <td>Data Structures</td>
                <td>DBMS</td>
                <td>OS</td>
                <td>Algorithms</td>
                <td>Digital Systems</td>
            </tr>
            <tr>
                <td>10:00-11:00</td>
                <td>OS</td>
                <td>Networking</td>
                <td>Web Tech</td>
                <td>DBMS</td>
                <td>Digital Systems</td>
            </tr>
            <tr>
                <td>11:00-12:00</td>
                <td>Algorithms</td>
                <td>Data Structures</td>
                <td>Networking</td>
                <td>OS</td>
                <td>Digital Systems</td>
            </tr>
            <tr>
    <td>12:00-01:00</td>
    <td>Database</td>
    <td>Operating Systems</td>
    <td>Software Eng</td>
    <td>Computer Networks</td>
    <td>Microprocessors</td>
</tr>

            <!-- Add more rows as needed -->
        </table>
    </div>

    <a href="staff-logout.php" class="btn">Logout</a>
</div>
</body>
</html>
