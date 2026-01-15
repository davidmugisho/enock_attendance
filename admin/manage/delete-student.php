<?php
include ('../includes/config.php');

if (isset($_GET['student'])) {
    $studentId = $_GET['student'];

    try {
        // Prepare query to fetch the current profile image path
        $query = "SELECT s_pic FROM students WHERE s_id = :student_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':student_id', $studentId, PDO::PARAM_INT);
        $stmt->execute();
        
        // Fetch the image path
        $currentImagePath = $stmt->fetchColumn();

        // Proceed with deleting the student record
        $query = "DELETE FROM students WHERE s_id = :student_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':student_id', $studentId, PDO::PARAM_INT);
        $query_execute = $stmt->execute();

        if ($query_execute) {
            // Delete the profile image if it exists
            if ($currentImagePath && file_exists($currentImagePath)) {
                unlink($currentImagePath);
            }

            echo "
                <script>
                    alert('Student deleted successfully!');
                    window.location.href = 'http://localhost/enock_attendance/admin/masterlist.php';
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Failed to delete student!');
                    window.location.href = 'http://localhost/enock_attendance/admin/masterlist.php';
                </script>
            ";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>