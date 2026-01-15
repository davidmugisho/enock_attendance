<?php
include("../includes/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['qr_code'])) {
        $qrCode = $_POST['qr_code'];
        
        // First, get the student/employee ID from QR code
        $selectStmt = $conn->prepare("SELECT s_id FROM students WHERE generated_code = :generated_code");
        $selectStmt->bindParam(":generated_code", $qrCode, PDO::PARAM_STR);

        if ($selectStmt->execute()) {
            $result = $selectStmt->fetch();
            if ($result !== false) {
                $studentID = $result["s_id"];
                $currentDate = date('Y-m-d');
                $currentTime = date('H:i:s');
                
                // Check if employee already has a Time In for today with no Time Out
                $checkStmt = $conn->prepare("SELECT * FROM attendance WHERE s_id = :student_id AND s_date = :current_date AND time_out IS NULL");
                $checkStmt->bindParam(":student_id", $studentID, PDO::PARAM_STR);
                $checkStmt->bindParam(":current_date", $currentDate, PDO::PARAM_STR);
                $checkStmt->execute();
                
                if ($checkStmt->rowCount() > 0) {
                    // Employee has already timed in today but not out - Record Time Out
                    $attendanceData = $checkStmt->fetch();
                    
                    // Calculate total hours worked
                    $timeIn = strtotime($attendanceData['s_time']);
                    $timeOut = strtotime($currentTime);
                    $totalSeconds = $timeOut - $timeIn;
                    $totalHours = round($totalSeconds / 3600, 2);
                    
                    // Determine status based on hours
                    $status = 'present';
                    if ($totalHours < 4) {
                        $status = 'half_day';
                    }
                    
                    // Update with Time Out, total_hours and status
                    $updateStmt = $conn->prepare("UPDATE attendance SET time_out = :time_out, total_hours = :total_hours, status = :status WHERE a_id = :attendance_id");
                    $updateStmt->bindParam(":time_out", $currentTime, PDO::PARAM_STR);
                    $updateStmt->bindParam(":total_hours", $totalHours, PDO::PARAM_STR);
                    $updateStmt->bindParam(":status", $status, PDO::PARAM_STR);
                    $updateStmt->bindParam(":attendance_id", $attendanceData['a_id'], PDO::PARAM_INT);
                    
                    if ($updateStmt->execute()) {
                        echo "
                            <script>
                                alert('Time Out recorded successfully!\\nHours worked: $totalHours');
                                window.location.href = 'http://localhost/enock_attendance/dashboard.php';
                            </script>
                        ";
                    } else {
                        echo "
                            <script>
                                alert('Error recording Time Out!');
                                window.location.href = 'http://localhost/enock_attendance/dashboard.php';
                            </script>
                        ";
                    }
                    
                } else {
                    // No Time In for today - Record Time In
                    try {
                        $stmt = $conn->prepare("INSERT INTO attendance (s_id, s_date, s_time, time_out, total_hours, status) VALUES (:tbl_student_id, :date_in, :time_in, NULL, NULL, 'present')");
                        
                        $stmt->bindParam(":tbl_student_id", $studentID, PDO::PARAM_STR); 
                        $stmt->bindParam(":date_in", $currentDate, PDO::PARAM_STR); 
                        $stmt->bindParam(":time_in", $currentTime, PDO::PARAM_STR);
                        
                        if ($stmt->execute()) {
                            echo "
                                <script>
                                    alert('Time In recorded successfully!');
                                    window.location.href = 'http://localhost/enock_attendance/dashboard.php';
                                </script>
                            ";
                        }
                        
                    } catch (PDOException $e) {
                        echo "
                            <script>
                                alert('Error: " . addslashes($e->getMessage()) . "');
                                window.location.href = 'http://localhost/enock_attendance/dashboard.php';
                            </script>
                        ";
                    }
                }
                
            } else {
                echo "
                    <script>
                        alert('No worker found with this QR Code!');
                        window.location.href = 'http://localhost/enock_attendance/dashboard.php';
                    </script>
                ";
            }
        } else {
            echo "
                <script>
                    alert('Failed to process QR Code!');
                    window.location.href = 'http://localhost/enock_attendance/dashboard.php';
                </script>
            ";
        }

    } else {
        echo "
            <script>
                alert('Please fill in all fields!');
                window.location.href = 'http://localhost/enock_attendance/dashboard.php';
            </script>
        ";
    }
}
?>