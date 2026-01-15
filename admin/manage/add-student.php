<?php
include '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['student_name'], $_POST['course_section'], $_POST['student_email'], $_POST['student_address'], $_POST['student_contact'], $_POST['student_day'], $_POST['student_month'], $_POST['generated_code']) && isset($_FILES['s_pic'])) {
        $studentName = $_POST['student_name'];
        $studentCourse = $_POST['course_section'];
        $studentEmail = $_POST['student_email'];
        $studentAddress = $_POST['student_address'];
        $studentContact = $_POST['student_contact'];
        $studentDay = $_POST['student_day'];
        $studentMonth = $_POST['student_month'];
        $generatedCode = $_POST['generated_code'];

        $image_01 = $_FILES['s_pic']['name'];
        $image_01_ext = pathinfo($image_01, PATHINFO_EXTENSION);
        $rename_image_01 = uniqid("pic", true) . '.' . $image_01_ext;
        $image_01_tmp_name = $_FILES['s_pic']['tmp_name'];
        $image_01_size = $_FILES['s_pic']['size'];
        $image_01_folder = 'uploads/' . $rename_image_01;

        if ($image_01_size > 50000000) {
            echo "<script>alert('The size of the image is too large...!!!');</script>";
        } else {
            // Check if the file was uploaded successfully
            if (move_uploaded_file($image_01_tmp_name, $image_01_folder)) {
                try {
                    $stmt = $conn->prepare("INSERT INTO students (sname, s_email, s_address, s_phone, s_course, s_day, s_month, generated_code, s_pic) VALUES (:student_name, :student_email, :student_address, :student_contact, :course_section, :student_day, :student_month, :generated_code, :image_01_folder)");

                    $stmt->bindParam(":student_name", $studentName, PDO::PARAM_STR);
                    $stmt->bindParam(":course_section", $studentCourse, PDO::PARAM_STR);
                    $stmt->bindParam(":student_email", $studentEmail, PDO::PARAM_STR);
                    $stmt->bindParam(":student_address", $studentAddress, PDO::PARAM_STR);
                    $stmt->bindParam(":student_contact", $studentContact, PDO::PARAM_STR);
                    $stmt->bindParam(":student_day", $studentDay, PDO::PARAM_STR);
                    $stmt->bindParam(":student_month", $studentMonth, PDO::PARAM_STR);
                    $stmt->bindParam(":generated_code", $generatedCode, PDO::PARAM_STR);
                    $stmt->bindParam(":image_01_folder", $image_01_folder, PDO::PARAM_STR);

                    $stmt->execute();

                    header("Location: http://localhost/enock_attendance/admin/masterlist.php");
                    exit();
                } catch (PDOException $e) {
                    echo "Error: " . $e->getMessage();
                }
            } else {
                echo "<script>alert('Failed to upload image.');</script>";
            }
        }
    } else {
        echo "<script>alert('Please fill in all fields and upload an image!'); window.location.href = 'http://localhost/enock_attendance/admin/masterlist.php';</script>";
    }
}
?>