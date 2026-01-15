<?php include 'includes/header.php'; ?>
<div class="main2">
    <div class="top">
        <div class="card">
            <div class="info2">

                <h2>"" Welcome To KIBALI Gold Attendance System</h2> <br>
                <hr>
                <hr>
                <div class="miner">

                    <div class="attendance-container row">
                        <div class="qr-container col-4">
                            <div class="scanner-con">
                                <h5 class="text-center">Scan your QR Code here for your attedance</h5>
                                <video id="interactive" class="viewport" width="100%">
                            </div>

                            <div class="qr-detected-container" style="display: none;">
                                <form action="./manage/add-attendance.php" method="POST">
                                    <h4 class="text-center">Worker QR Detected!</h4>
                                    <input type="hidden" id="detected-qr-code" name="qr_code">
                                    <div class="mybtn">
                                    <button type="submit" >Submit Attendance</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        
                    </div>
                </div>
            </div>
            <div class="attendance-list">
                            <h4>List of Present workers</h4>
                            <div class="table-container table-responsive">
                                <table class="table text-center table-sm" id="attendanceTable" border="1px">
                                    <thead class="thead-dark">
                                    
                                        <tr>
                                            <th scope="col">N∘</th>
                                            <th scope="col">profile</th>
                                            <th scope="col">Names</th>
                                            <th scope="col">Department</th>
                                            <th scope="col">contact</th>
                                            <th scope="col">Work email</th>
                                            <th scope="col">Time In</th>
                                            <th scope="col">Time Out</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Total Hours</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                        $date =  date("Y-m-d");

                                        $stmt = $conn->prepare("SELECT * FROM attendance LEFT JOIN students ON students.s_id = attendance.s_id WHERE s_date like '%$date%' order by s_time DESC");
                                        $stmt->execute();
                                        $count=0;

                                        $result = $stmt->fetchAll();

                                        foreach ($result as $row) {
                                            $count++;
                                            $attendanceID = $row["a_id"];
                                            $attendancePic = $row["s_pic"];
                                            $studentName = $row["sname"];
                                            $studentCourse = $row["s_course"];
                                            $studentContact = $row["s_phone"];
                                            $studentEmail = $row["s_email"];
                                            $timeIn = $row["s_time"];
                                            $dateIn = $row["s_date"];
                                            $timeOut = $row["time_out"];
                                            $totalHours = $row["total_hours"];
                                            $status = $row["status"];
                                        ?>

                                            <tr>
                                                <th scope="row"><?= $count?></th>
                                                <th scope="row"><img src="./admin/manage/<?=$attendancePic?>" alt="" width="80px" height="70px"> </th>
                                                <td><?= $studentName ?></td>
                                                <td><?= $studentCourse ?></td>
                                                <td><?= $studentContact ?></td> 
                                                <td><?= $studentEmail ?></td> 
                                                <td><?= $timeIn ?></td>
                                                <td>
                                                    <?php 
                                                    if (!empty($timeOut)) {
                                                        echo $timeOut;
                                                    } else {
                                                        echo '<span class="text-warning" style="color: orange;">Not Clocked Out</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    if ($status == 'present') {
                                                        echo '<span class="badge badge-success" style="background: green; color: white; padding: 3px 8px; border-radius: 4px;">Present</span>';
                                                    } elseif ($status == 'late') {
                                                        echo '<span class="badge badge-warning" style="background: orange; color: white; padding: 3px 8px; border-radius: 4px;">Late</span>';
                                                    } elseif ($status == 'half_day') {
                                                        echo '<span class="badge badge-info" style="background: blue; color: white; padding: 3px 8px; border-radius: 4px;">Half Day</span>';
                                                    } elseif ($status == 'absent') {
                                                        echo '<span class="badge badge-danger" style="background: red; color: white; padding: 3px 8px; border-radius: 4px;">Absent</span>';
                                                    } else {
                                                        echo '<span class="badge badge-secondary" style="background: gray; color: white; padding: 3px 8px; border-radius: 4px;">' . ($status ?: 'Pending') . '</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    if (!empty($totalHours)) {
                                                        echo number_format($totalHours, 2) . ' hrs';
                                                    } else {
                                                        echo '<span class="text-muted">-</span>';
                                                    }
                                                    ?>
                                                </td>
                                               
                                            </tr>

                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
        </div>   
    </div>
    <?php include 'includes/footer.php'; ?>
</div>
<!-- Bootstrap JS -->
<script src="assets/js/slim_min.js"></script>
    <script src="assets/js/popper_min.js"></script>
    <script src="assets/js/booostrap.js"></script>

    <!-- instascan Js -->
    <script src="./assets/js/instascan_min.js"></script>

    <script>

        
        let scanner;

        function startScanner() {
            scanner = new Instascan.Scanner({ video: document.getElementById('interactive') });

            scanner.addListener('scan', function (content) {
                $("#detected-qr-code").val(content);
                console.log(content);
                scanner.stop();
                document.querySelector(".qr-detected-container").style.display = '';
                document.querySelector(".scanner-con").style.display = 'none';
            });

            Instascan.Camera.getCameras()
                .then(function (cameras) {
                    if (cameras.length > 0) {
                        scanner.start(cameras[0]);
                    } else {
                        console.error('No cameras found.');
                        alert('No cameras found.');
                    }
                })
                .catch(function (err) {
                    console.error('Camera access error:', err);
                    alert('Camera access error: ' + err);
                });
        }

        document.addEventListener('DOMContentLoaded', startScanner);

        function deleteAttendance(id) {
            if (confirm("Do you want to remove this attendance?")) {
                window.location = "./endpoint/delete-attendance.php?attendance=" + id;
            }
        }
    </script>