<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}   

$user_id = $_SESSION['user_id'];
$studentNumber = $_SESSION['Student_Num']; 

include('dbconnection.php');

// Get selected school year and semester from the form submission
$schoolYear = isset($_POST['school_year']) ? $_POST['school_year'] : '2023-2024'; // Default to 2023-2024
$semester = isset($_POST['semester']) ? $_POST['semester'] : '1st'; // Default to 1st semester

// Fetch account data from the database based on student number, school year, and semester
$sql = "SELECT student_account, amount, date, status FROM account WHERE Student_Number = ? AND year = ? AND sem = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $studentNumber, $schoolYear, $semester);
$stmt->execute();
$result = $stmt->get_result();

// Create an array to store the fetched account data
$accounts = [];
while ($row = $result->fetch_assoc()) {
    $accounts[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Summary</title>
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <!-- Link to External CSS -->
    <link rel="stylesheet" href="styles/summary.css">
    <link rel="stylesheet" href="main.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Side Navbar -->
     <!-- Sidebar -->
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
                <span>Account Summary</span>
            </div>
        </div>

        <div class="container">
            <div class="header1">
                <div class="balance-dues">
                    <span>BALANCE/DUES</span>
                </div>
                <form method="POST" action="">
                    <div class="sy-sem">
                        <label for="school-year">S.Y. / SEM</label>
                        <select name="school_year" id="school-year">
                            <option value="2023-2024" <?php echo $schoolYear == '2023-2024' ? 'selected' : ''; ?>>2023-2024</option>
                            <option value="2024-2025" <?php echo $schoolYear == '2024-2025' ? 'selected' : ''; ?>>2024-2025</option>
                        </select>
                        /
                        <select name="semester" id="semester">
                            <option value="1st" <?php echo $semester == '1st' ? 'selected' : ''; ?>>1ST</option>
                            <option value="2nd" <?php echo $semester == '2nd' ? 'selected' : ''; ?>>2ND</option>
                        </select>
                        <button type="submit">Submit</button>
                    </div>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>STUDENT ACCOUNT</th>
                        <th>AMOUNT</th>
                        <th>DATE</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Loop through the account data and output each account
                    foreach ($accounts as $account) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($account['student_account']) . "</td>";
                        echo "<td>" . htmlspecialchars($account['amount']) . "</td>";
                        echo "<td>" . htmlspecialchars($account['date']) . "</td>";
                        echo "<td>" . htmlspecialchars($account['status']) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                    <tr>
                        <td>Total</td>
                        <td>
                            <?php
                            // Calculate total amount
                            $total = 0;
                            foreach ($accounts as $account) {
                                $total += $account['amount'];
                            }
                            echo number_format($total, 2);  // Format the total to 2 decimal places
                            ?>
                        </td>
                        <td></td>
                        <td>Paid by Scholarship</td>
                    </tr>
                </tbody>
            </table>

            <div class="footer">
                <p>
                <div class="footer-top">FOR PAYMENT SETTLEMENT (if there is any):<br></div>   
                    Please visit the Registrar's Office on the 2nd floor of the San Bartolome Campus (Main Campus) located at 673 Quirino Highway, Novaliches, Quezon City, Metro Manila.
                </p>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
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
            if (confirm("Are you sure you want to log out?")) {
                // Redirect to the logout page or perform other logout actions
                window.location.href = "index.html"; // Replace with your actual logout URL
            }
        }
    </script>
</body>
</html>
