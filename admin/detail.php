<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enock QR Attendance System</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/boostrap.css">

    <!-- Data Table -->
    <link rel="stylesheet" href="assets/css/table.css" />
    <link rel="stylesheet" href="assets/css/view_student.css" type="text/css">
    <!-- <link rel="stylesheet" href="assets2/css/style.css" type="text/css"> -->


</head>

<body>
    <?php include './includes/header.php'; ?>

    <div class="main">

        <div class="student-container">
            <div class="student-list">
                <div class="title">
                    <h4>Attandance Management</h4>
                    <!-- <button class="btn btn-dark" data-toggle="modal" data-target="#addStudentModal">Add Student</button> -->
                </div>
                <hr>
                <div class="table-container table-responsive">
                    <table class="table text-center table-sm" id="studentTable">
                        <thead class="thead-dark">
                            <tr>
                                <th scope="col">N∘</th>
                                <th scope="col">Profile</th>
                                <th scope="col">Names</th>
                                <th scope="col">Department</th>
                                <th scope="col">contact</th>
                                <th scope="col">Work email</th>
                                <th scope="col">Time In</th>
                                <th scope="col">Day Salary</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php


                            $stmt = $conn->prepare("SELECT * FROM attendance LEFT JOIN students ON students.s_id = attendance.s_id  WHERE attendance.s_id = :tag order by s_time DESC");
                            // Bind the parameter and execute the statement
                            $stmt->execute(['tag' => $_GET['tag']]);

                            $result = $stmt->fetchAll();
                            $count = 0;
                            $totalSDay = 0; // Initialize total s_day
                            foreach ($result as $row) {
                                $count++;
                                $attendanceID = $row["a_id"];
                                $studentID = $row["s_id"];
                                $attendancePic = $row["s_pic"];
                                $studentName = $row["sname"];
                                $qrCode = $row["generated_code"];
                                $studentCourse = $row["s_course"];
                                $studentContact = $row["s_phone"];
                                $studentEmail = $row["s_email"];
                                $timeIn = $row["s_time"];
                                $studentDay = $row["s_day"];
                                $dateIn = $row["s_date"];
                                $totalSDay += $studentDay; // Accumulate the s_day total
                            ?>

                                <tr>
                                    <td scope="row"><?= $count ?></td>
                                    <td id="studentpic-<?= $studentID ?>"><img src="./manage/<?= $attendancePic ?>" alt="profile" width="80px" height="70px"></td>
                                    <td id="studentName-<?= $studentID ?>"><?= $studentName ?></td>
                                    <td id="studentCourse-<?= $studentID ?>"><?= $studentCourse ?></td>
                                    <td id="updateStudentphone-<?= $studentID ?>"><?= $studentContact ?></td>
                                    <td id="updateStudentemail-<?= $studentID ?>"><?= $studentEmail ?></td>
                                    <td id="updateStudentemail-<?= $studentID ?>"><?= $timeIn ?></td>
                                    <td id="updateStudentemail-<?= $studentID ?>"><?= $studentDay ?></td>
                                    <td>
                                        <div class="action-button">

                                            <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#qrCodeModal<?= $studentID ?>"><img src="https://cdn-icons-png.flaticon.com/512/1341/1341632.png" alt="" width="16"></button>

                                            <!-- QR Modal -->

                                            <div class="modal fade" id="qrCodeModal<?= $studentID ?>" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"><?= $studentName ?>'s QR Code</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= $qrCode ?>" alt="" width="300">
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--  -->
                                        </div>
                                    </td>
                                </tr>

                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="total-sday" style="color: red; font-weight: bold; font-size:18px; text-align:center;">
                    Paid Salary: <?= $totalSDay ?>
                </div>
                <?php
                $sel = $conn->prepare("SELECT * FROM students WHERE s_id = :tag");
                $sel->execute(['tag' => $_GET['tag']]);
                $result = $sel->setFetchMode(PDO::FETCH_ASSOC);
                if ($row = $sel->fetch()) {
                    $count++ ?>
                    <div class="total-smonth" style="color: blue; font-weight: bold; font-size:20px; text-align:center;">
                        Expected Monthly Salary: <?php echo $row['s_month']; ?>
                    </div>

                <?php }
                ?>

            </div>

        </div>
    </div>
    <?php include './includes/footer.php'; ?>




    <!-- Bootstrap JS -->
    <script src="assets/js/slim_min.js"></script>
    <script src="assets/js/popper_min.js"></script>
    <script src="assets/js/booostrap.js"></script>

    <!-- Data Table -->
    <script src="assets/js/dataTables.js"></script>

    <script>
        $(document).ready(function() {
            $('#studentTable').DataTable();
        });

        function updateStudent(id) {
            $("#updateStudentModal").modal("show");

            let updateStudentId = $("#studentID-" + id).text();
            let updateStudentName = $("#studentName-" + id).text();
            let updateStudentCourse = $("#studentCourse-" + id).text();
            let updateStudentemail = $("#updateStudentemail-" + id).text();
            let updateStudentaddress = $("#updateStudentaddress-" + id).text();
            let updateStudentphone = $("#updateStudentphone-" + id).text();

            $("#updateStudentId").val(updateStudentId);
            $("#updateStudentName").val(updateStudentName);
            $("#updateStudentCourse").val(updateStudentCourse);
            $("#updateStudentemail").val(updateStudentemail);
            $("#updateStudentaddress").val(updateStudentaddress);
            $("#updateStudentphone").val(updateStudentphone);
        }

        function deleteAttendance(id) {
            if (confirm("Do you want to delete this attandance??")) {
                window.location = "./manage/delete-attendance.php?attendance=" + id;
            }
        }

        function generateRandomCode(length) {
            const characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
            let randomString = '';

            for (let i = 0; i < length; i++) {
                const randomIndex = Math.floor(Math.random() * characters.length);
                randomString += characters.charAt(randomIndex);
            }

            return randomString;
        }

        function generateQrCode() {
            const qrImg = document.getElementById('qrImg');

            let text = generateRandomCode(10);
            $("#generatedCode").val(text);

            if (text === "") {
                alert("Please enter text to generate a QR code.");
                return;
            } else {
                const apiUrl = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(text)}`;

                qrImg.src = apiUrl;
                document.getElementById('studentName').style.pointerEvents = 'none';
                document.getElementById('studentCourse').style.pointerEvents = 'none';
                document.querySelector('.modal-close').style.display = '';
                document.querySelector('.qr-con').style.display = '';
                document.querySelector('.qr-generator').style.display = 'none';
            }
        }
    </script>

</body>


</html>