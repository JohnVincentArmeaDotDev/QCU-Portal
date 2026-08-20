<?php
    session_start();

    if (isset($_SESSION['Student_Num'])) {
        $studentNumber = $_SESSION['Student_Num'];
    } else {
        echo "No student number found.";
        exit;
    }

    include('dbconnection.php');

    // Fetch student profile information
    $sql = "SELECT * FROM student_profile WHERE Student_Number = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $studentNumber); 
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Check if student data exists, otherwise set empty values
    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
    } else {
        // Set empty values if no student data found
        $student = [
            'Student_Image' => '',
            'Student_Number' => '',
            'Student Status' => '',
            'First_name' => '',
            'Middle_name' => '',
            'Last_name' => '',
            'Course' => '',
            'Gender' => '',
            'Civil_Status' => '',
            'Birth_Day' => '',
            'Birth_place' => '',
            'Address' => '',
            'Email_Address' => '',
            'Contact_No' => '',
            'Father' => '',
            'Father_Occupation' => '',
            'Mother' => '',
            'Mother_Occupation' => '',
            'Parents_Contact_No' => '',
            'Previous_School' => '',
            'Batch' => '',
            'Date Uploaded' => ''
        ];
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $retype_password = $_POST['retype_password'];
    
        // Validate inputs
        if (empty($old_password) || empty($new_password) || empty($retype_password)) {
            $error = "All fields are required.";
        } elseif ($new_password !== $retype_password) {
            $error = "New passwords do not match.";
        } elseif (strlen($new_password) < 6) {
            $error = "Password must be at least 6 characters long.";
        } else {
            // Fetch the user's password from the user_account table
            $sql = "SELECT pass FROM student_account WHERE Student_Number = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $studentNumber);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                // Check if old password is correct
                if ($old_password != $user['pass']) {
                    $error = "Old password is incorrect.";
                } else {
                    // Update the password in the user_account table
                    $sql = "UPDATE student_account SET pass = ? WHERE Student_Number = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ss", $new_password, $studentNumber);
                    
                    if ($stmt->execute()) {
                        $success = "Password updated successfully!";
                    } else {
                        $error = "Failed to update password. Please try again.";
                    }
                }
            } else {
                $error = "User account not found.";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <link rel="stylesheet" href="styles/profile.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

   <!-- Side Navbar -->
   <div class="sidebar" id="sidebar">

<div class="sidebar-item" data-text="Dashboard"><a href="dashboard.php">
    <div class="icon"><i class="fas fa-tachometer-alt"></i></div> 
    <span class="sidebar-text">DASHBOARD</span></a>
</div>
<div class="sidebar-item" data-text="Profile"><a href="profile.php">
    <div class="icon"><i class="fas fa-user"></i></div> 
    <span class="sidebar-text">PROFILE</span></a>
</div>
<div class="sidebar-item" data-text="Subjects"><a href="subjects.php">
    <div class="icon"><i class="fas fa-book"></i></div> 
    <span class="sidebar-text">SUBJECTS</span></a>
</div>
<div class="sidebar-item" data-text="Requirements"><a href="requirements.php">
    <div class="icon"><i class="fas fa-file-alt"></i></div> 
    <span class="sidebar-text">REQUIREMENTS</span></a>
</div>
<div class="sidebar-item" data-text="Announcements"><a href="announcements.php">
    <div class="icon"><i class="fas fa-bullhorn"></i></div>
    <span class="sidebar-text">ANNOUNCEMENTS</span></a>
</div>
<div class="sidebar-item" data-text="Organizations"><a href="organization.php">
    <div class="icon"><i class="fas fa-users"></i></div> 
    <span class="sidebar-text">ORGANIZATIONS</span></a>
</div>
<div class="sidebar-item" data-text="Account Summary"><a href="account.php">
    <div class="icon"><i class="fas fa-money-bill-wave"></i></div> 
    <span class="sidebar-text">ACCOUNT SUMMARY</span></a>
</div>
<div class="sidebar-item" data-text="Grades"><a href="grades.php">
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
</div>

    <!-- Main Content -->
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

        <!-- Title -->
        <div class="title-section">
            <div class="title-box">
                <span>Student Profile</span>
            </div>
            <div class="container">
                <div class="profile-box">
                    <div class="contact-info">
                        <p><span class="label">Student Number:</span> <input type="text" id="firstName" value="<?php echo $student['Student_Number']; ?>" disabled></p>
                        <p><span class="label">Student Status:</span> <input type="text" id="middleName" value="<?php echo $student['Student Status']; ?>" disabled></p>
                        <p><span class="label">First Name:</span> <input type="text" id="firstName" value="<?php echo $student['First_name']; ?>" disabled></p>
                        <p><span class="label">Middle Name:</span> <input type="text" id="middleName" value="<?php echo $student['Middle_name']; ?>" disabled></p>
                        <p><span class="label">Last Name:</span> <input type="text" id="lastName" value="<?php echo $student['Last_name']; ?>" disabled></p>
                        <p><span class="label">Course:</span> <input type="text" id="course" value="<?php echo $student['Course']; ?>" disabled></p>
                        <p><span class="label">Gender:</span> <input type="text" id="gender" value="<?php echo $student['Gender']; ?>" disabled></p>
                        <p><span class="label">Civil Status:</span> <input type="text" id="civilStatus" value="<?php echo $student['Civil_Status']; ?>" disabled></p>
                        <p><span class="label">Birthday:</span> <input type="text" id="birthday" value="<?php echo $student['Birth_Day']; ?>" disabled></p>
                        <p><span class="label">Birthplace:</span> <input type="text" id="birthplace" value="<?php echo $student['Birth_place']; ?>" disabled></p>
                        <p><span class="label">Address:</span> <input type="text" id="address" value="<?php echo $student['Address']; ?>" disabled></p>
                        <p><span class="label">Email Address:</span> <input type="text" id="emailAddress" value="<?php echo $student['Email_Address']; ?>" disabled></p>
                        <p><span class="label">Contact No.:</span> <input type="text" id="contactNo" value="<?php echo $student['Contact_No']; ?>" disabled></p>
                        <p><span class="label">Father:</span> <input type="text" id="fatherName" value="<?php echo $student['Father']; ?>" disabled></p>
                        <p><span class="label">Father Occupation:</span> <input type="text" id="fatherOccupation" value="<?php echo $student['Father_Occupation']; ?>" disabled></p>
                        <p><span class="label">Mother:</span> <input type="text" id="motherName" value="<?php echo $student['Mother']; ?>" disabled></p>
                        <p><span class="label">Mother Occupation:</span> <input type="text" id="motherOccupation" value="<?php echo $student['Mother_Occupation']; ?>" disabled></p>
                        <p><span class="label">Mother Contact No.:</span> <input type="text" id="motherContactNo" value="<?php echo $student['Parents_Contact_No']; ?>" disabled></p>
                        <p><span class="label">Previous School:</span> <input type="text" id="previousSchool" value="<?php echo $student['Previous_School']; ?>" disabled></p>
                        <p><span class="label">Batch:</span> <input type="text" id="batch" value="<?php echo $student['Batch']; ?>" disabled></p>
                        <p><span class="label">Date Uploaded:</span> <input type="text" id="dateUploaded" value="<?php echo $student['Date_Uploaded']; ?>" disabled></p>
                    </div>
                </div>
            
                <div class="profile-box">
                    <h3>Change Password:</h3>
                    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
                    <?php if (isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
                    <form method="POST" action="">
                        <div class="change-password">
                            <label for="old-password">TYPE OLD PASSWORD:</label>
                            <input type="password" id="old-password" name="old_password" required>

                            <label for="new-password">TYPE NEW PASSWORD:</label>
                            <input type="password" id="new-password" name="new_password" required>

                            <label for="retype-password">RETYPE NEW PASSWORD:</label>
                            <input type="password" id="retype-password" name="retype_password" required>

                            <button type="submit">Update</button>
                        </div>
                    </form>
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
