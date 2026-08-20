<?php
session_start();

$user_id = $_SESSION['user_id'];
$studentNumber = $_SESSION['Student_Num']; 

include('dbconnection.php');

// Fetch requirements from the database
$sql = "SELECT sf10, sanscript, diploma, birth_certificate, good_moral, medical_certificate, xray 
        FROM requirements WHERE student_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $studentNumber);  // Use "s" for string (student_number is VARCHAR)
$stmt->execute();
$result = $stmt->get_result();

// Fetch the first (and should be only) row of requirements data
$requirements = $result->fetch_assoc();

// Close the statement and connection
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <!-- Link to External CSS -->
    <link rel="stylesheet" href="styles/reqs.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
            <a href="index.php" onclick="confirmLogout()">
                <div class="icon"><i class="fa-solid fa-right-from-bracket"></i></div>
                <span class="sidebar-text">LOGOUT</span>
            </a>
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

        <div class="title-section">
            <div class="title-box">
                <span>Requirements</span>
            </div>
        </div>

        <div class="container">
            <h1>Requirements Status</h1>
            <p>Check the status of your submitted requirements. If any requirement is missing, please contact the school registrar.</p>
            
            <!-- Output values from the database directly -->
            <div class="requirement">
                <label for="form138">SF10 (Form 137)</label>
                <input type="text" id="form138" name="form138" value="<?php echo isset($requirements['sf10']) ? $requirements['sf10'] : 'Not Available'; ?>" readonly>
                <small>Remarks: <?php echo isset($requirements['sf10']) ? $requirements['sf10'] : 'Not Available'; ?></small>
            </div>

            <div class="requirement">
                <label for="sanscript">Sanscript</label>
                <input type="text" id="sanscript" name="sanscript" value="<?php echo isset($requirements['sanscript']) ? $requirements['sanscript'] : 'Not Available'; ?>" readonly>
                <small>Remarks: <?php echo isset($requirements['sanscript']) ? $requirements['sanscript'] : 'Not Available'; ?></small>
            </div>

            <div class="requirement">
                <label for="diploma">Diploma</label>
                <input type="text" id="diploma" name="diploma" value="<?php echo isset($requirements['diploma']) ? $requirements['diploma'] : 'Not Available'; ?>" readonly>
                <small>Remarks: <?php echo isset($requirements['diploma']) ? $requirements['diploma'] : 'Not Available'; ?></small>
            </div>

            <div class="requirement">
                <label for="birth-certificate">Birth Certificate</label>
                <input type="text" id="birth-certificate" name="birth-certificate" value="<?php echo isset($requirements['birth_certificate']) ? $requirements['birth_certificate'] : 'Not Available'; ?>" readonly>
                <small>Remarks: <?php echo isset($requirements['birth_certificate']) ? $requirements['birth_certificate'] : 'Not Available'; ?></small>
            </div>

            <div class="requirement">
                <label for="good-moral">Good Moral</label>
                <input type="text" id="good-moral" name="good-moral" value="<?php echo isset($requirements['good_moral']) ? $requirements['good_moral'] : 'Not Available'; ?>" readonly>
                <small>Remarks: <?php echo isset($requirements['good_moral']) ? $requirements['good_moral'] : 'Not Available'; ?></small>
            </div>

            <div class="requirement">
                <label for="medical-certificate">Medical Certificate</label>
                <input type="text" id="medical-certificate" name="medical-certificate" value="<?php echo isset($requirements['medical_certificate']) ? $requirements['medical_certificate'] : 'Not Available'; ?>" readonly>
                <small>Remarks: <?php echo isset($requirements['medical_certificate']) ? $requirements['medical_certificate'] : 'Not Available'; ?></small>
            </div>

            <div class="requirement">
                <label for="xray">XRAY</label>
                <input type="text" id="xray" name="xray" value="<?php echo isset($requirements['xray']) ? $requirements['xray'] : 'Not Available'; ?>" readonly>
                <small>Remarks: <?php echo isset($requirements['xray']) ? $requirements['xray'] : 'Not Available'; ?></small>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        let menuVisible = false;

        function toggleMenu() {
            const menu = document.getElementById('menu');
            const hamburgerButton = document.querySelector('.hamburger-button');
            
            menu.style.left = menuVisible ? '-200px' : '0';
            menuVisible = !menuVisible;
            
            hamburgerButton.classList.toggle('active');
        }

        function navigateTo(sectionId) {
            alert('Navigating to ' + sectionId);
        }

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
            if (confirm("Are you sure you want to log out?")) {
                // Redirect to the logout page or perform other logout actions
                window.location.href = "index.html"; // Replace with your actual logout URL
            }
        }
    </script>
</body>
</html>
