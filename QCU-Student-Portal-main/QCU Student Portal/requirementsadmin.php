<?php
include('dbconnection.php');

// Initialize variables to hold the current status values
$sf10_status = 'Not passed';
$transcript_status = 'Not passed';
$diploma_status = 'Not passed';
$birth_certificate_status = 'Not passed';
$good_moral_status = 'Not passed';
$medical_certificate_status = 'Not passed';
$xray_status = 'Not passed';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if each field is set and use a default value if not
    $student_no = $_POST['student-no'] ?? ''; // Default to empty string if not set
    $sf10_status = $_POST['sf10-status'] ?? 'Not passed';
    $transcript_status = $_POST['transcript-status'] ?? 'Not passed';
    $diploma_status = $_POST['diploma-status'] ?? 'Not passed';
    $birth_certificate_status = $_POST['birth-certificate-status'] ?? 'Not passed';
    $good_moral_status = $_POST['good-moral-status'] ?? 'Not passed';
    $medical_certificate_status = $_POST['medical-certificate-status'] ?? 'Not passed';
    $xray_status = $_POST['xray-status'] ?? 'Not passed';

    // Sanitize the input values to prevent SQL injection
    $student_no = mysqli_real_escape_string($conn, $student_no);
    $sf10_status = mysqli_real_escape_string($conn, $sf10_status);
    $transcript_status = mysqli_real_escape_string($conn, $transcript_status);
    $diploma_status = mysqli_real_escape_string($conn, $diploma_status);
    $birth_certificate_status = mysqli_real_escape_string($conn, $birth_certificate_status);
    $good_moral_status = mysqli_real_escape_string($conn, $good_moral_status);
    $medical_certificate_status = mysqli_real_escape_string($conn, $medical_certificate_status);
    $xray_status = mysqli_real_escape_string($conn, $xray_status);

    // Check if the record for this student already exists
    $check_query = "SELECT * FROM requirements WHERE Student_Number = '$student_no'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // If the record exists, update the record
        $update_query = "UPDATE requirements SET 
                            sf10 = '$sf10_status', 
                            sanscript = '$transcript_status', 
                            diploma = '$diploma_status', 
                            birth_certificate = '$birth_certificate_status', 
                            good_moral = '$good_moral_status', 
                            medical_certificate = '$medical_certificate_status', 
                            xray = '$xray_status' 
                        WHERE Student_Number = '$student_no'";
        $result = mysqli_query($conn, $update_query);
        if ($result) {
            echo "<script>alert('Record updated successfully!');</script>";
        } else {
            echo "<script>alert('Failed to update record: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        // If the record does not exist, insert a new record
        $insert_query = "INSERT INTO requirements (Student_Number, sf10, sanscript, diploma, birth_certificate, good_moral, medical_certificate, xray) 
                        VALUES ('$student_no', '$sf10_status', '$transcript_status', '$diploma_status', '$birth_certificate_status', '$good_moral_status', '$medical_certificate_status', '$xray_status')";
        $result = mysqli_query($conn, $insert_query);

        if ($result) {
            echo "<script>alert('Record added successfully!');</script>";
        } else {
            echo "<script>alert('Failed to add record: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Requirements</title>
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <link rel="stylesheet" href="styles/requirementsadmin.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <header>
        <!-- Side Navbar -->
        <div class="sidebar" id="sidebar">
    <div class="sidebar-item" data-text="Dashboard"><a href="admin_registrar_dashboard.php">
        <div class="icon"><i class="fas fa-tachometer-alt"></i></div> 
        <span class="sidebar-text">DASHBOARD</span></a>
    </div>
    <div class="sidebar-item" data-text="Profile"><a href="profileadmin.php">
        <div class="icon"><i class="fas fa-user"></i></div> 
        <span class="sidebar-text">PROFILE</span></a>
    </div>
    <div class="sidebar-item" data-text="Requirements"><a href="requirementsadmin.php">
        <div class="icon"><i class="fas fa-file-alt"></i></div>
        <span class="sidebar-text">REQUIREMENTS</span></a>
    </div>
    <div class="sidebar-item" data-text="Subjects"><a href="subjectsadmin.php">
        <div class="icon"><i class="fas fa-book"></i></div> 
        <span class="sidebar-text">SUBJECTS</span></a>
    </div>
    
    <div class="sidebar-item" data-text="Announcements"><a href="announcementadmin.php">
        <div class="icon"><i class="fas fa-bullhorn"></i></div>
        <span class="sidebar-text">ANNOUNCEMENTS</span></a>
    </div>

    <div class="sidebar-item" data-text="Account Summary"><a href="accountsummary.php">
        <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
        <span class="sidebar-text">ACCOUNT SUMMARY</span></a>
    </div>
    
    <div class="sidebar-item" data-text="Grades"><a href="gradesadmin.php">
        <div class="icon"><i class="fas fa-graduation-cap"></i></div> 
        <span class="sidebar-text">GRADES</span></a>
    </div>
    
    <div class="sidebar-item" data-text="Logout">
        <a href="javascript:void(0);" onclick="confirmLogout()">
            <div class="icon"><i class="fa-solid fa-right-from-bracket"></i></div>
            <span class="sidebar-text">LOGOUT</span>
        </a>
    </div>
</div>

        <div class="main-content" id="main-content">
            <div class="header">
                <div class="hamburger" id="hamburger">&#9776;</div>
                <div class="header-content">
                    <img src="images/QCU LOGO.png" alt="Logo" class="logo-image">
                    <span class="logo-text">
                        <span class="ibang">IBANG</span>
                        <span class="klase">KLASE</span>
                        <span class="sa">SA</span>
                        <span class="qcu">QCU</span>
                    </span>
                    <img src="images/QC LOGO.png" alt="Logo" class="logo-image">
                </div>
            </div>
            <div class="title-section">
                <div class="title-box">
                    <span>(Registrar)Admin - Manage REQUIREMENTS</span>
                </div>

                <main>
                    <div class="container">
                        <h1>Requirements</h1>
                        <br>
                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="student-no">Student No.:</label>
                                <input type="text" pattern="\d{2}-\d{4}" title="Student Number must be in the format 00-0000" id="student-no" name="student-no" placeholder="Enter the student number" required>
                            </div>
                            <div class="requirement-status">
                                <h2>Requirement Status</h2>
                                <br>
                                <p class="ann">Check the status of your submitted requirements. If any requirement is missing, please contact the school registrar.</p>
                                <br>
                                <div class="requirement-section">
                                    <div class="requirement-item">
                                        <div class="requirement-label">SF10 (Form 137)</div>
                                        <div class="requirement-status-container">
                                            <select id="sf10-status" name="sf10-status">
                                                <option value="passed">Passed</option>
                                                <option value="Not passed">Not passed</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="requirement-section">
                                    <div class="requirement-item">
                                        <div class="requirement-label">Transcript of Records</div>
                                        <div class="requirement-status-container">
                                            <select id="transcript-status" name="transcript-status">
                                                <option value="passed">Passed</option>
                                                <option value="Not passed">Not passed</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="requirement-section">
                                    <div class="requirement-item">
                                        <div class="requirement-label">Diploma</div>
                                        <div class="requirement-status-container">
                                            <select id="diploma-status" name="diploma-status">
                                                <option value="passed">Passed</option>
                                                <option value="Not passed">Not passed</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="requirement-section">
                                    <div class="requirement-item">
                                        <div class="requirement-label">Birth Certificate</div>
                                        <div class="requirement-status-container">
                                            <select id="birth-certificate-status" name="birth-certificate-status">
                                                <option value="passed">Passed</option>
                                                <option value="Not passed">Not passed</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="requirement-section">
                                    <div class="requirement-item">
                                        <div class="requirement-label">Good Moral Certificate</div>
                                        <div class="requirement-status-container">
                                            <select id="good-moral-status" name="good-moral-status">
                                                <option value="passed">Passed</option>
                                                <option value="Not passed">Not passed</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="requirement-section">
                                    <div class="requirement-item">
                                        <div class="requirement-label">Medical Certificate</div>
                                        <div class="requirement-status-container">
                                            <select id="medical-certificate-status" name="medical-certificate-status">
                                                <option value="passed">Passed</option>
                                                <option value="Not passed">Not passed</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="requirement-section">
                                    <div class="requirement-item">
                                        <div class="requirement-label">Xray</div>
                                        <div class="requirement-status-container">
                                            <select id="xray-status" name="xray-status">
                                                <option value="passed">Passed</option>
                                                <option value="Not passed">Not passed</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br><br>
                            <button type="submit" class="save-button">Save</button>
                        </form>
                    </div>
                </main>
            </div>
        </div>
    </header>

    <script>
    document.getElementById('hamburger').onclick = function () {
        var sidebar = document.getElementById('sidebar');
        var mainContent = document.getElementById('main-content');
        var hamburger = document.getElementById('hamburger');

        if (sidebar.style.width === '60px' || sidebar.style.width === '') {
            sidebar.style.width = '200px';
            mainContent.style.marginLeft = '200px';
            hamburger.innerHTML = '&#10006;';
            showSidebarText(true);
        } else {
            sidebar.style.width = '60px';
            mainContent.style.marginLeft = '60px';
            hamburger.innerHTML = '&#9776;';
            showSidebarText(false);
        }
    };

    function showSidebarText(show) {
        var textElements = document.querySelectorAll('.sidebar-text');
        textElements.forEach(function (text) {
            text.style.display = show ? 'inline' : 'none';
        });
    }

    function confirmLogout() {
        Swal.fire({
            title: "Are you sure?",
            text: "You will be logged out!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, log out!",
            cancelButtonText: "No, cancel!",
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect to the logout page if confirmed
                window.location.href = "index.php";
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                // Optionally show a cancellation message
                Swal.fire({
                    title: "Cancelled",
                    text: "You are still logged in.",
                    icon: "error",
                    confirmButtonText: "OK"
                });
            }
        });
    }
</script>

<script>
    // Update remarks based on requirement status
    const statusSelect = document.querySelectorAll('select');
    statusSelect.forEach((select) => {
        select.addEventListener('change', (event) => {
            const remarks = event.target.nextElementSibling;
            if (event.target.value === 'passed') {
                remarks.textContent = 'Remarks: Passed';
            } else {
                remarks.textContent = 'Remarks: Missing, please submit to the registrar';
            }
        });
    });
</script>

</body>
</html>
