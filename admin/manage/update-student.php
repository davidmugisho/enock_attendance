<?php
include '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['student_id'], $_POST['student_name'], $_POST['course_section'], $_POST['student_email'], $_POST['student_address'], $_POST['student_contact'], $_POST['student_day'], $_POST['student_month'])) {
        $studentId = $_POST['student_id'];
        $studentName = $_POST['student_name'];
        $studentCourse = $_POST['course_section'];
        $studentEmail = $_POST['student_email'];
        $studentAddress = $_POST['student_address'];
        $studentContact = $_POST['student_contact'];
        $studentDay = $_POST['student_day'];
        $studentMonth = $_POST['student_month'];

        // Prepare the query to get the current image path
        try {
            $stmt = $conn->prepare("SELECT s_pic FROM students WHERE s_id = :student_id");
            $stmt->bindParam(":student_id", $studentId, PDO::PARAM_INT);
            $stmt->execute();
            $currentImage = $stmt->fetchColumn();
        } catch (PDOException $e) {
            echo "Error:" . $e->getMessage();
            exit();
        }

        // Handle file upload if a new file is provided
        if (!empty($_FILES['s_pic']['name'])) {
            $image_01 = $_FILES['s_pic']['name'];
            $image_01_ext = pathinfo($image_01, PATHINFO_EXTENSION);
            $rename_image_01 = uniqid("pic", true) . '.' . $image_01_ext;
            $image_01_tmp_name = $_FILES['s_pic']['tmp_name'];
            $image_01_size = $_FILES['s_pic']['size'];
            $image_01_folder = 'uploads/' . $rename_image_01;

            if ($image_01_size > 50000000) {
                echo "<script>alert('The size of your image is too large...!!!');</script>";
            } else {
                // Move the new uploaded file to the destination folder
                if (move_uploaded_file($image_01_tmp_name, $image_01_folder)) {
                    // Delete the old image if it exists
                    if ($currentImage && file_exists($currentImage)) {
                        unlink($currentImage);
                    }

                    // Update the database with the new image path
                    try {
                        $stmt = $conn->prepare("UPDATE students SET sname = :student_name, s_email = :student_email, s_address = :student_address, s_phone = :student_contact, s_course = :course_section, s_day = :student_day, s_month = :student_month, s_pic = :image_01_folder WHERE s_id = :student_id");

                        $stmt->bindParam(":student_id", $studentId, PDO::PARAM_INT);
                        $stmt->bindParam(":student_name", $studentName, PDO::PARAM_STR);
                        $stmt->bindParam(":course_section", $studentCourse, PDO::PARAM_STR);
                        $stmt->bindParam(":student_email", $studentEmail, PDO::PARAM_STR);
                        $stmt->bindParam(":student_address", $studentAddress, PDO::PARAM_STR);
                        $stmt->bindParam(":student_contact", $studentContact, PDO::PARAM_STR);
                        $stmt->bindParam(":student_day", $studentDay, PDO::PARAM_STR);
                        $stmt->bindParam(":student_month", $studentMonth, PDO::PARAM_STR);
                        $stmt->bindParam(":image_01_folder", $image_01_folder, PDO::PARAM_STR);

                        $stmt->execute();

                        header("Location: http://localhost/enock_attendance/admin/masterlist.php");
                        exit();
                    } catch (PDOException $e) {
                        echo "Error:" . $e->getMessage();
                    }
                } else {
                    echo "<script>alert('Failed to upload image.');</script>";
                }
            }
        } else {
            // Update other details without changing the image
            try {
                $stmt = $conn->prepare("UPDATE students SET sname = :student_name, s_email = :student_email, s_address = :student_address, s_phone = :student_contact, s_course = :course_section, s_day = :student_day, s_month = :student_month WHERE s_id = :student_id");

                $stmt->bindParam(":student_id", $studentId, PDO::PARAM_INT);
                $stmt->bindParam(":student_name", $studentName, PDO::PARAM_STR);
                $stmt->bindParam(":course_section", $studentCourse, PDO::PARAM_STR);
                $stmt->bindParam(":student_email", $studentEmail, PDO::PARAM_STR);
                $stmt->bindParam(":student_address", $studentAddress, PDO::PARAM_STR);
                $stmt->bindParam(":student_contact", $studentContact, PDO::PARAM_STR);
                $stmt->bindParam(":student_day", $studentDay, PDO::PARAM_STR);
                $stmt->bindParam(":student_month", $studentMonth, PDO::PARAM_STR);

                $stmt->execute();

                header("Location: http://localhost/enock_attendance/admin/masterlist.php");
                exit();
            } catch (PDOException $e) {
                echo "Error:" . $e->getMessage();
            }
        }
    } else {
        echo "<script>alert('Please fill in all fields!'); window.location.href = 'http://localhost/enock_attendance/admin/masterlist.php';</script>";
    }
}
?>