<?php
    // Include the database connection
    include('dbconnection.php');

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
        // Collect and sanitize the form data
        $studentNumber = mysqli_real_escape_string($conn, $_POST['studentNumber']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
        $middleName = mysqli_real_escape_string($conn, $_POST['middleName']);
        $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
        $course = mysqli_real_escape_string($conn, $_POST['course']);
        $gender = mysqli_real_escape_string($conn, $_POST['gender']);
        $civilStatus = mysqli_real_escape_string($conn, $_POST['civilStatus']);
        $birthday = mysqli_real_escape_string($conn, $_POST['birthday']);
        $birthplace = mysqli_real_escape_string($conn, $_POST['birthplace']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);
        $emailAddress = mysqli_real_escape_string($conn, $_POST['emailAddress']);
        $contactNo = mysqli_real_escape_string($conn, $_POST['contactNo']);
        $fatherName = mysqli_real_escape_string($conn, $_POST['fatherName']);
        $fatherOccupation = mysqli_real_escape_string($conn, $_POST['fatherOccupation']);
        $motherName = mysqli_real_escape_string($conn, $_POST['motherName']);
        $motherOccupation = mysqli_real_escape_string($conn, $_POST['motherOccupation']);
        $motherContactNo = mysqli_real_escape_string($conn, $_POST['motherContactNo']);
        $previousSchool = mysqli_real_escape_string($conn, $_POST['previousSchool']);
        $batch = mysqli_real_escape_string($conn, $_POST['batch']);
        $dateUploaded = mysqli_real_escape_string($conn, $_POST['dateUploaded']);

        // Insert data into the database
        $query = "INSERT INTO student_profile (Student_Number, `Student Status`, First_name, Middle_name, Last_name, Course, Gender, Civil_Status, Birth_Day, Birth_place, Address, Email_Address, Contact_No, Father, Father_Occupation, Mother, Mother_Occupation, Parents_Contact_No, Previous_School, Batch, Date_Uploaded)
          VALUES ('$studentNumber', '$status', '$firstName', '$middleName', '$lastName', '$course', '$gender', '$civilStatus', '$birthday', '$birthplace', '$address', '$emailAddress', $contactNo, '$fatherName', '$fatherOccupation', '$motherName', '$motherOccupation', $motherContactNo, '$previousSchool', '$batch', '$dateUploaded')";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Student profile added successfully!');</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }

    $studentData = null; // Initialize variable to hold retrieved student data

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
            // Collect and sanitize the search input
            $searchStudentNumber = mysqli_real_escape_string($conn, $_POST['searchStudentNumber']);

            // Search the database
            $query = "SELECT * FROM student_profile WHERE Student_Number = '$searchStudentNumber'";
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                // Fetch the data
                $studentData = mysqli_fetch_assoc($result);
            } else {
                echo "<script>alert('Student not found.');</script>";
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
            // Collect and sanitize the student number for deletion
            $studentNumberToDelete = mysqli_real_escape_string($conn, $_POST['studentNumber']);
        
            // Delete the record from the database
            $deleteQuery = "DELETE FROM student_profile WHERE Student_Number = '$studentNumberToDelete'";
        
            if (mysqli_query($conn, $deleteQuery)) {
                echo "<script>alert('Student profile deleted successfully!');</script>";
            } else {
                echo "<script>alert('Error deleting student profile: " . mysqli_error($conn) . "');</script>";
            }
        }


        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
            // Collect and sanitize the form data
            $studentNumber = mysqli_real_escape_string($conn, $_POST['studentNumber']);
            $status = mysqli_real_escape_string($conn, $_POST['status']);
            $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
            $middleName = mysqli_real_escape_string($conn, $_POST['middleName']);
            $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
            $course = mysqli_real_escape_string($conn, $_POST['course']);
            $gender = mysqli_real_escape_string($conn, $_POST['gender']);
            $civilStatus = mysqli_real_escape_string($conn, $_POST['civilStatus']);
            $birthday = mysqli_real_escape_string($conn, $_POST['birthday']);
            $birthplace = mysqli_real_escape_string($conn, $_POST['birthplace']);
            $address = mysqli_real_escape_string($conn, $_POST['address']);
            $emailAddress = mysqli_real_escape_string($conn, $_POST['emailAddress']);
            $contactNo = mysqli_real_escape_string($conn, $_POST['contactNo']);
            $fatherName = mysqli_real_escape_string($conn, $_POST['fatherName']);
            $fatherOccupation = mysqli_real_escape_string($conn, $_POST['fatherOccupation']);
            $motherName = mysqli_real_escape_string($conn, $_POST['motherName']);
            $motherOccupation = mysqli_real_escape_string($conn, $_POST['motherOccupation']);
            $motherContactNo = mysqli_real_escape_string($conn, $_POST['motherContactNo']);
            $previousSchool = mysqli_real_escape_string($conn, $_POST['previousSchool']);
            $batch = mysqli_real_escape_string($conn, $_POST['batch']);
            $dateUploaded = mysqli_real_escape_string($conn, $_POST['dateUploaded']);
        
            // Update the student record
            $query = "UPDATE student_profile 
                      SET `Student Status` = '$status', 
                          First_name = '$firstName', 
                          Middle_name = '$middleName', 
                          Last_name = '$lastName', 
                          Course = '$course', 
                          Gender = '$gender', 
                          Civil_Status = '$civilStatus', 
                          Birth_Day = '$birthday', 
                          Birth_place = '$birthplace', 
                          Address = '$address', 
                          Email_Address = '$emailAddress', 
                          Contact_No = '$contactNo', 
                          Father = '$fatherName', 
                          Father_Occupation = '$fatherOccupation', 
                          Mother = '$motherName', 
                          Mother_Occupation = '$motherOccupation', 
                          Parents_Contact_No = '$motherContactNo', 
                          Previous_School = '$previousSchool', 
                          Batch = '$batch', 
                          Date_Uploaded = '$dateUploaded' 
                      WHERE Student_Number = '$studentNumber'";
        
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Student profile updated successfully!');</script>";
            } else {
                echo "<script>alert('Error updating student profile: " . mysqli_error($conn) . "');</script>";
            }
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Student Profiles</title>
    <link rel="stylesheet" href="styles/profileadmin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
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
                <span>(Registrar)Admin - Manage Student Profiles</span>
            </div>

            <div class="searchsection">
                <form method="POST" action="profileadmin.php">
                    <label for="searchStudent">Search Student:</label>
                    <input type="text" id="searchStudentNumber" name="searchStudentNumber" placeholder="Enter Student Number">
                    <button name="search">Search</button>
                </form>
            </div>

            <!-- Profile Section -->
            <div class="container">
        <div class="profile-box">
            <div class="contact-info">
            <form method="POST" action="profileadmin.php">
                <p><span class="label">Student Number:</span> 
                    <input type="text" id="studentNumber" name="studentNumber" pattern="\d{2}-\d{4}" required value="<?php echo $studentData['Student_Number'] ?? ''; ?>" readonly>
                </p>
                <p><span class="label">Status:</span> 
                    <select id="status" name="status" style ="width:180px;">
                        <option value="regular" <?php echo ($studentData['Student Status'] ?? '') === 'regular' ? 'selected' : ''; ?>>Regular</option>
                        <option value="irregular" <?php echo ($studentData['Student Status'] ?? '') === 'irregular' ? 'selected' : ''; ?>>Irregular</option>
                    </select>
                </p>
                <p><span class="label">First Name:</span> 
                    <input type="text" id="firstName" name="firstName" value="<?php echo $studentData['First_name'] ?? ''; ?>">
                </p>
                <p><span class="label">Middle Name:</span> 
                    <input type="text" id="middleName" name="middleName" value="<?php echo $studentData['Middle_name'] ?? ''; ?>">
                </p>
                <p><span class="label">Last Name:</span> 
                    <input type="text" id="lastName" name="lastName" value="<?php echo $studentData['Last_name'] ?? ''; ?>">
                </p>
                <p><span class="label">Course:</span> 
                <select id="course" name="course" style ="width:180px;">
                    <option value="BSA" <?php echo ($studentData['Course'] ?? '') == 'BSA' ? 'selected' : ''; ?>>BSA</option>
                    <option value="BS Entrep" <?php echo ($studentData['Course'] ?? '') == 'BS Entrep' ? 'selected' : ''; ?>>BS Entrep</option>
                    <option value="BECEd" <?php echo ($studentData['Course'] ?? '') == 'BECEd' ? 'selected' : ''; ?>>BECEd</option>
                    <option value="IE" <?php echo ($studentData['Course'] ?? '') == 'IE' ? 'selected' : ''; ?>>IE</option>
                    <option value="BSECE" <?php echo ($studentData['Course'] ?? '') == 'BSECE' ? 'selected' : ''; ?>>BSECE</option>
                    <option value="BSIT" <?php echo ($studentData['Course'] ?? '') == 'BSIT' ? 'selected' : ''; ?>>BSIT</option>
                    <option value="BSCS" <?php echo ($studentData['Course'] ?? '') == 'BSCS' ? 'selected' : ''; ?>>BSCS</option>
                    <option value="BSIS" <?php echo ($studentData['Course'] ?? '') == 'BSIS' ? 'selected' : ''; ?>>BSIS</option>
                </select>
                </p>
                <p><span class="label">Gender:</span> 
                <select id="gender" name="gender" style ="width:180px;">
                    <option value="Male" <?php echo ($studentData['Gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($studentData['Gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                </select>
                </p>
                <p><span class="label">Civil Status:</span> 
                <select id="civilStatus" name="civilStatus" style ="width:180px;">
                    <option value="Single" <?php echo ($studentData['Civil_Status'] ?? '') == 'Single' ? 'selected' : ''; ?>>Single</option>
                    <option value="Married" <?php echo ($studentData['Civil_Status'] ?? '') == 'Married' ? 'selected' : ''; ?>>Married</option>
                </select>
                </p>
                <p><span class="label">Birthday:</span> 
                    <input type="text" id="birthday" name="birthday" value="<?php echo $studentData['Birth_Day'] ?? ''; ?>">
                </p>
                <p><span class="label">Birthplace:</span> 
                    <input type="text" id="birthplace" name="birthplace" value="<?php echo $studentData['Birth_place'] ?? ''; ?>">
                </p>
                <p><span class="label">Address:</span> 
                    <input type="text" id="address" name="address" value="<?php echo $studentData['Address'] ?? ''; ?>">
                </p>
                <p><span class="label">Email Address:</span> 
                    <input type="email" id="emailAddress" name="emailAddress" value="<?php echo $studentData['Email_Address'] ?? ''; ?>">
                </p>
                <p><span class="label">Contact No.:</span> 
                <input 
                    type="text" 
                    id="contactNo" 
                    name="contactNo" 
                    value="<?php echo $studentData['Contact_No'] ?? ''; ?>" 
                    minlength="11" 
                    maxlength="11" 
                    pattern="\d{11}"
                    title="Please enter exactly 11 numeric characters"  
                >
                </p>
                <p><span class="label">Father:</span> 
                    <input type="text" id="fatherName" name="fatherName" value="<?php echo $studentData['Father'] ?? ''; ?>">
                </p>
                <p><span class="label">Father Occupation:</span> 
                    <input type="text" id="fatherOccupation" name="fatherOccupation" value="<?php echo $studentData['Father_Occupation'] ?? ''; ?>">
                </p>
                <p><span class="label">Mother:</span> 
                    <input type="text" id="motherName" name="motherName" value="<?php echo $studentData['Mother'] ?? ''; ?>">
                </p>
                <p><span class="label">Mother Occupation:</span> 
                    <input type="text" id="motherOccupation" name="motherOccupation" value="<?php echo $studentData['Mother_Occupation'] ?? ''; ?>">
                </p>
                <p><span class="label">Mother Contact No.:</span> 
                <input 
                    type="text" 
                    id="motherContactNo" 
                    name="motherContactNo" 
                    value="<?php echo $studentData['Parents_Contact_No'] ?? ''; ?>" 
                    minlength="11" 
                    maxlength="11" 
                    pattern="\d{11}" 
                    title="Please enter exactly 11 numeric characters" 
                >
                </p>
                <p><span class="label">Previous School:</span> 
                    <input type="text" id="previousSchool" name="previousSchool" value="<?php echo $studentData['Previous_School'] ?? ''; ?>">
                </p>
                <p><span class="label">Batch:</span> 
                    <input type="text" id="batch" name="batch" value="<?php echo $studentData['Batch'] ?? ''; ?>">
                </p>
                <p><span class="label">Date Uploaded:</span> 
                    <input type="text" id="dateUploaded" name="dateUploaded" value="<?php echo $studentData['Date_Uploaded'] ?? ''; ?>">
                </p>
                <button name="update" style="background-color:green; color: white;">Update</button>
                <button name="delete" style="background-color:red; color:white;">Delete</button>
                </form>
            </div>
        </div>
    </div>

        


        <br><br><br>
        <h3 style="margin-left: 200px;">ADD STUDENT PROFILE</h3>
        <div class="container">
            <div class="profile-box">
                <div class="contact-info">
                                <form action="profileadmin.php" method="POST">
                    <p><span class="label">Student Number:</span> 
                    <input type="text" name="studentNumber" value="" pattern="\d{2}-\d{4}" title="Student Number must be in the format 00-0000" required>
                    </p>
                    <p><span class="label">Status:</span> 
                        <select name="status" style ="width:180px;">
                            <option value="Regular">Regular</option>
                            <option value="Irregular">Irregular</option>
                        </select>
                    </p>
                    <p><span class="label">First Name:</span> 
                        <input type="text" name="firstName" value="" required>
                    </p>
                    <p><span class="label">Middle Name:</span> 
                        <input type="text" name="middleName" value="">
                    </p>
                    <p><span class="label">Last Name:</span> 
                        <input type="text" name="lastName" value="" required>
                    </p>
                    <p><span class="label">Course:</span> 
                    <select name="course" style ="width:180px;">
                            <option value="BSA">BSA</option>
                            <option value="BS Entrep">BS Entrep</option>
                            <option value="BECEd">BECEd</option>
                            <option value="IE">IE</option>
                            <option value="BSECE">BSECE</option>
                            <option value="BSIT">BSIT</option>
                            <option value="BSCS">BSCS</option>
                            <option value="BSIS">BSIS</option>
                        </select>
                    </p>
                    <p><span class="label">Gender:</span> 
                        <select name="gender" style ="width:180px;">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </p>
                    <p><span class="label">Civil Status:</span> 
                        <select name="civilStatus" style ="width:180px;">
                            <option value="Single">Single</option>
                            <option value="Married">Married</option>
                        </select>
                    </p>
                    <p><span class="label">Birthday:</span> 
                        <input type="text" name="birthday" value="">
                    </p>
                    <p><span class="label">Birthplace:</span> 
                        <input type="text" name="birthplace" value="">
                    </p>
                    <p><span class="label">Address:</span> 
                        <input type="text" name="address" value="">
                    </p>
                    <p><span class="label">Email Address:</span> 
                        <input type="email" name="emailAddress" value="">
                    </p>
                    <p><span class="label">Contact No.:</span> 
                        <input type="Number" name="contactNo" value="" minlength="11" maxlength="11"/>
                    </p>
                    <p><span class="label">Father:</span> 
                        <input type="text" name="fatherName" value="">
                    </p>
                    <p><span class="label">Father Occupation:</span> 
                        <input type="text" name="fatherOccupation" value="">
                    </p>
                    <p><span class="label">Mother:</span> 
                        <input type="text" name="motherName" value="">
                    </p>
                    <p><span class="label">Mother Occupation:</span> 
                        <input type="text" name="motherOccupation" value="">
                    </p>
                    <p><span class="label">Mother Contact No.:</span> 
                        <input type="number" name="motherContactNo" minlength="11" maxlength="11" value="">
                    </p>
                    <p><span class="label">Previous School:</span> 
                        <input type="text" name="previousSchool" value="">
                    </p>
                    <p><span class="label">Batch:</span> 
                        <input type="text" name="batch" value="">
                    </p>
                    <p><span class="label">Date Uploaded:</span> 
                        <input type="text" name="dateUploaded" value="">
                    </p>
                    <button name="add" style="background-color: blue; color: white;">Add Student</button>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

// Toggle the sidebar and change hamburger to X
document.getElementById('hamburger').onclick = function() {
    var sidebar = document.getElementById('sidebar');
    var mainContent = document.getElementById('main-content');
    var hamburger = document.getElementById('hamburger');

    if (sidebar.style.width === '60px' || sidebar.style.width === '') {
        sidebar.style.width = '200px'; // Expand the sidebar
        mainContent.style.marginLeft = '200px'; // Adjust main content
        hamburger.innerHTML = '&#10006;'; // Change to X symbol
        showSidebarText(true); // Show sidebar text
    } else {
        sidebar.style.width = '60px'; // Collapse the sidebar
        mainContent.style.marginLeft = '60px'; // Adjust main content
        hamburger.innerHTML = '&#9776;'; // Change back to hamburger
        showSidebarText(false); // Hide sidebar text
    }
};

function showSidebarText(show) {
    var textElements = document.querySelectorAll('.sidebar-text');
    textElements.forEach(function(text) {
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
</body>
</html>