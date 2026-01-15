<?php include 'includes/config.php';
session_start();?> 
<?php if (empty($_SESSION['a_id'])) {
   header('location:index.php');
} ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attend</title>
    <link rel="shortcut icon" href="images/aidrop.png" type="image/png">
    <link rel="stylesheet" href="assets/css/style.css" type="text/css">
    <link rel="stylesheet" href="assets/css/form.css" type="text/css">
    <link rel="stylesheet" href="assets/css/view_student.css" type="text/css">
</head>
<body>
<nav class="header">
    <div class="logo"><a href="http://localhost/enock_attendance/dashboard.php"><img src="./images/worker.png" width="100px" alt=""></a></div>
    <div class="left"><h1>KIBALI GOLD ATTENDANCE SYSTEM</h1> </div>
    <div class="right">
        <Ul>
        <li> <a href="http://localhost/enock_attendance/admin/masterlist.php">👁Workers👁</a></li>
        <li> <a href="http://localhost/enock_attendance/admin/masterattand.php">👁Attandance👁</a></li>
            <li> <a href="#">My account</a>
            <div class="subtub">
                <ul>
                   <!-- <li> <a href="#"><img src="images/student.png" width="60px" alt=""></a></li> -->
                    <li><a href="./signupuse.php">register User</a></li>
                    <li><a href="./signupad.php">register Admin</a></li>
                    <li><a href="./logout.php">Logout</a></li>
                </ul>
            </div>
        
            </li>
        </Ul>
    </div>
</nav>