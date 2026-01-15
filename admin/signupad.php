<!-- copyright @ RUTECO LTD -->

<?php include 'includes/config.php';?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cuu.com</title>
    <link rel="shortcut icon" href="images/aidrop.png" type="image/png">
    <link rel="stylesheet" href="assets2/css/style.css" type="text/css">
    <link rel="stylesheet" href="assets2/css/form.css" type="text/css">
</head>
<body>
<?php include './includes/header.php'; ?>
<div class="main4">
    <div class="top4">
        <div class="card4">
            <div class="info4">
                <h2>REGISTER AS ADMIN</h2>
                <?php
            if (isset($_POST['register'])){
                $s_name = $_POST['a_name'];
                $s_email = $_POST['a_email'];
                $a_password = $_POST['a_password'];
                $pass2 = crypt($a_password,'./4-6B-Za-b');
                $insert = ("INSERT INTO admin(id , adname, email, password)
                values(null, '".$s_name ."', '".$s_email."','".$pass2."')"); 
                $result = $conn->exec($insert);
                if ($result){
                    echo "<font size='5px' padding='8px' color='green' text-align='center'>Registered As Admin successfully.</font>"; 
                }else{
                    echo "<font size='5px' padding='8px' color='red' text-align='center'>Soory, Something went wrong.</font>";
                }
            }
            ?>
                <form method="post">
                    <input type="text" name="a_name" placeholder="..................Enter Admin full name.................." required>
                    <input type="email" name="a_email" placeholder="...................Enter Admin email....................." required>
                    <input type="text" name="a_password" placeholder="...................Enter Admin password................." required>
                    <input type="password" name="aconf_password" placeholder=".................Confirm Admin paasword..............." required>
                    <button type="submit" name="register" class="mybtn2">Register Now</button> <br>

                    <!--  russance company-->


                </form>
            </div>
        </div>
    </div>
</div>
</body>
<?php include 'includes/footer.php'; ?>