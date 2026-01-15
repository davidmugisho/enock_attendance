<?php include 'includes/config.php';?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kibali.com</title>
    <link rel="shortcut icon" href="images/aidrop.png" type="image/png">
    <link rel="stylesheet" href="assets2/css/style.css" type="text/css">
    <link rel="stylesheet" href="assets2/css/form.css" type="text/css">
</head>
<body>
<nav class="header">
    <div class="logo"><a href="./dashboard.php"><img src="images/shopping_cart.png" width="100px" alt=""></a></div>
    <div class="left"><h1>KIBALI GOLD ATTENDANCE SYSTEM</h1> </div>
    <div class="right">
        <Ul>
            <li> <a href="http://localhost/enock_attendance/dashboard.php">BACK</a>
            </li>
        </Ul>
    </div>
</nav>
<div class="main4">
    <div class="top4">
        <div class="card4">
            <div class="info4">
                <h2>LOG IN AS ADMIN</h2>
                <?php 
            if (isset($_POST['login'])){
                $a_email = $_POST['a_email'];
                $a_password = $_POST['a_password'];
                $pass2 = crypt($a_password,'./4-6B-Za-b');
                $se = $conn -> prepare("SELECT * FROM admin WHERE  email='".$a_email."' and password='".$pass2."'");
                $se ->execute();
                $result = $se ->setFetchMode(PDO::FETCH_ASSOC);
                if($row = $se ->fetch()){
                    session_start();
                    $_SESSION["a_id"] = $row["id"];
                    $_SESSION["a_name"] = $row["adname"];
                    $_SESSION["a_email"] = $row["email"];
                    
                   
                    header('location: http://localhost/enock_attendance/admin/masterlist.php');     
                }else{?>

                <script>
                    alert("Invalid UserName or passWord...!!!");
                </script>

               <?php    
                } 
                              
            }            
 ?>
                <form method="post">
                    <input type="email" name="a_email" placeholder=" Enter your email" required>
                    <input type="password" name="a_password" placeholder="Enter Your password" required>
                    <button type="submit" name="login" class="mybtn2">Login Now</button><br> 

                    
                </form>
            </div>
        </div>
    </div>
</div>
</body>
<?php include 'includes/footer.php'; ?>