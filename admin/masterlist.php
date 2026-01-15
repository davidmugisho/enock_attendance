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
                    <h4>List of Workers</h4>
                    <button class="btn btn-dark" data-toggle="modal" data-target="#addStudentModal">Add Worker</button>
                </div>
                <hr>
                <div class="table-container table-responsive">
                    <table class="table text-center table-sm" id="studentTable">
                        <thead class="thead-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">profile</th>
                                <th scope="col">Names</th>
                                <th scope="col">Department</th>
                                <th scope="col">Work email</th>
                                <th scope="col">address</th>
                                <th scope="col">contact</th>
                                <th scope="col" >Dayly earn</th>
                                <th scope="col" >Monthly earn</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php 
                                

                                $stmt = $conn->prepare("SELECT * FROM students");
                                $stmt->execute();
                
                                $result = $stmt->fetchAll();
                
                                foreach ($result as $row) {
                                    $studentID = $row["s_id"];
                                    $studentName = $row["sname"];
                                    $studentCourse = $row["s_course"];
                                    $qrCode = $row["generated_code"];
                                    $semail = $row["s_email"];
                                    $saddress = $row["s_address"];
                                    $sphone = $row["s_phone"];
                                    $sday = $row["s_day"];
                                    $smonth = $row["s_month"];
                                    $spic = $row["s_pic"];
                                ?>

                                <tr>
                                    <th scope="row" id="studentID-<?= $studentID ?>"><?= $studentID ?></th>
                                    <td id="studentpic-<?= $studentID ?>"><img src="./manage/<?= $spic ?>" alt="profile" width="80px" height="70px"></td>
                                    <td id="studentName-<?= $studentID ?>"><?= $studentName ?></td>
                                    <td id="studentCourse-<?= $studentID ?>"><?= $studentCourse ?></td>
                                    <td id="updateStudentemail-<?= $studentID ?>"><?= $semail ?></td>
                                    <td id="updateStudentaddress-<?= $studentID ?>"><?= $saddress ?></td>
                                    <td id="updateStudentphone-<?= $studentID ?>"><?= $sphone ?></td>
                                    <td id="updateStudentday-<?= $studentID ?>" ><?= $sday ?></td>
                                    <td id="updateStudentmonth-<?= $studentID ?>" ><?= $smonth ?></td>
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

                                            <button class="btn btn-secondary btn-sm" onclick="updateStudent(<?= $studentID ?>)">&#128393;</button>
                                            <button class="btn btn-danger btn-sm" onclick="deleteStudent(<?= $studentID ?>)">&#10006;</button>
                                        </div>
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
    <?php include './includes/footer.php'; ?>
    

    <!-- Add Modal -->
    <div class="modal fade" id="addStudentModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="addStudent" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addStudent">Add Worker</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="./manage/add-student.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                            <label for="studentName">Upload Your Profile:</label>
                            <input type="file" class="form-control" id="studentpic" name="s_pic" required>
                        </div>
                        <div class="form-group">
                            <label for="studentName">Full Name:</label>
                            <input type="text" class="form-control" id="studentName" name="student_name" required>
                        </div>
                        <div class="form-group">
                            <label for="studentCourse">Department:</label>
                            <input type="text" class="form-control" id="studentCourse" name="course_section" required>
                        </div>
                        <div class="form-group">
                            <label for="studentEmail">Work Email:</label>
                            <input type="text" class="form-control" id="studentemail" name="student_email" required>
                        </div>
                        <div class="form-group">
                            <label for="studentAddress">Address:</label>
                            <input type="text" class="form-control" id="studentAddress" name="student_address" required>
                        </div>
                        <div class="form-group">
                            <label for="studentContact">Contact:</label>
                            <input type="text" class="form-control" id="studentContact" name="student_contact" required>
                        </div>
                        <div class="form-group">
                            <label for="studentDay">Day Salary:</label>
                            <input type="number" class="form-control" id="studentDay" name="student_day" required>
                        </div>
                        <div class="form-group">
                            <label for="studentMonth">Month Salary:</label>
                            <input type="number" class="form-control" id="studentMonth" name="student_month" required>
                        </div>
                        <button type="button" class="btn btn-secondary form-control qr-generator" onclick="generateQrCode()">Generate QR Code</button>

                        <div class="qr-con text-center" style="display: none;">
                            <input type="hidden" class="form-control" id="generatedCode" name="generated_code">
                            <p>Take a pic with your qr code.</p>
                            <img class="mb-4" src="" id="qrImg" alt="">
                        </div>
                        <div class="modal-footer modal-close" style="display: none;">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-dark">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Modal -->
    <div class="modal fade" id="updateStudentModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="updateStudent" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateStudent">Update Worker</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="./manage/update-student.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" class="form-control" id="updateStudentId" name="student_id">
                        <div class="form-group">
                            <label for="studentName">Upload Your Profile:</label>
                            <input type="file" class="form-control" id="updateStudentpic" name="s_pic">
                        </div>
                        <div class="form-group">
                            <label for="updateStudentName">Full Name:</label>
                            <input type="text" class="form-control" id="updateStudentName" name="student_name">
                        </div>
                        <div class="form-group">
                            <label for="updateStudentCourse">Department:</label>
                            <input type="text" class="form-control" id="updateStudentCourse" name="course_section">
                        </div>
                        <div class="form-group">
                            <label for="updateStudentemail">Work Email:</label>
                            <input type="text" class="form-control" id="updateStudentemail" name="student_email">
                        </div>
                        <div class="form-group">
                            <label for="updateStudentaddress">Address:</label>
                            <input type="text" class="form-control" id="updateStudentaddress" name="student_address">
                        </div>
                        <div class="form-group">
                            <label for="updateStudentphone">contact:</label>
                            <input type="text" class="form-control" id="updateStudentphone" name="student_contact">
                        </div>
                        <div class="form-group">
                            <label for="updateStudentday">day salary:</label>
                            <input type="text" class="form-control" id="updateStudentday" name="student_day">
                        </div>
                        <div class="form-group">
                            <label for="updateStudentmonth">Month Salary:</label>
                            <input type="text" class="form-control" id="updateStudentmonth" name="student_month">
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-dark">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
    
    

    <!-- Bootstrap JS -->
    <script src="assets/js/slim_min.js"></script>
    <script src="assets/js/popper_min.js"></script>
    <script src="assets/js/booostrap.js"></script>

    <!-- Data Table -->
    <script src="assets/js/dataTables.js"></script>

    <script>
        $(document).ready( function () {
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
            let updateStudentday = $("#updateStudentday-" + id).text();
            let updateStudentmonth = $("#updateStudentmonth-" + id).text();

            $("#updateStudentId").val(updateStudentId);
            $("#updateStudentName").val(updateStudentName);
            $("#updateStudentCourse").val(updateStudentCourse);
            $("#updateStudentemail").val(updateStudentemail);
            $("#updateStudentaddress").val(updateStudentaddress);
            $("#updateStudentphone").val(updateStudentphone);
            $("#updateStudentday").val(updateStudentday);
            $("#updateStudentmonth").val(updateStudentmonth);
        }

        function deleteStudent(id) {
            if (confirm("Do you want to delete this student?")) {
                window.location = "./manage/delete-student.php?student=" + id;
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