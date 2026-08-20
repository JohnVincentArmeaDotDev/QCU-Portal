<?php
Session_start();

$user_id = $_SESSION['user_id'];
$studentNumber = $_SESSION['Student_Num']; 

// Get AY and semester from the form submission (use default values if not provided)
$ay = isset($_POST['ay']) ? $_POST['ay'] : '2023-2024';
$semester = isset($_POST['semester']) ? $_POST['semester'] : '1st';

// Include database connection
include('dbconnection.php');

// Fetch Core Subjects for the same student based on AY and Semester
$coreSubjectsQuery = "SELECT * FROM subjects WHERE Subject_type = 'major' AND Student_Number = '$studentNumber' AND year = '$ay' AND sem = '$semester'";
$coreSubjectsResult = $conn->query($coreSubjectsQuery);

// Fetch Minor Subjects for the same student based on AY and Semester
$minorSubjectsQuery = "SELECT * FROM subjects WHERE Subject_type = 'minor' AND Student_Number = '$studentNumber' AND year = '$ay' AND sem = '$semester'";
$minorSubjectsResult = $conn->query($minorSubjectsQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects</title>
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <link rel="stylesheet" href="styles/subs.css">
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
            <span>SUBJECTS</span>
        </div>
        <!-- Dropdowns for AY/SY and Semester -->
        <form method="POST" action="subjects.php">
            <div class="dropdown-section">
                <div class="dropdown-group">
                    <label for="ay">AY:</label>
                    <select id="ay" name="ay">
                        <option value="2023-2024" <?php echo ($ay == '2023-2024') ? 'selected' : ''; ?>>2023-2024</option>
                        <option value="2024-2025" <?php echo ($ay == '2024-2025') ? 'selected' : ''; ?>>2024-2025</option>
                        <!-- Add more options as needed -->
                    </select>
                </div>
                <div class="dropdown-group">
                    <label for="semester">Semester:</label>
                    <select id="semester" name="semester">
                        <option value="1st" <?php echo ($semester == '1st') ? 'selected' : ''; ?>>1st Semester</option>
                        <option value="2nd" <?php echo ($semester == '2nd') ? 'selected' : ''; ?>>2nd Semester</option>
                    </select>
                </div>
                <button type="submit">Submit</button>
            </div>
        </form>
        </div>
    </div>

    <!-- Tables Section -->
    <div class="table-section">
        <!-- Core Subjects Table -->
        <div class="table-container">
            <h3>CORE SUBJECTS</h3>
            <table class="subjects-table">
                <thead>
                    <tr>
                        <th>SUBJECT CODE</th>
                        <th>SUBJECT NAME</th>
                        <th>SECTION</th>
                        <th>DAYS</th>
                        <th>TIME</th>
                        <th>ROOM</th>
                        <th>UNITS</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($coreSubjectsResult->num_rows > 0): ?>
                    <?php while ($row = $coreSubjectsResult->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['subject_code']); ?></td>
                            <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['section']); ?></td>
                            <td><?php echo htmlspecialchars($row['days']); ?></td>
                            <td><?php echo htmlspecialchars($row['time']); ?></td>
                            <td><?php echo htmlspecialchars($row['room']); ?></td>
                            <td><?php echo htmlspecialchars($row['units']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">No Core Subjects Found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>

        <!-- Minor Subjects Table -->
        <div class="table-container">
            <h3>MINOR SUBJECTS</h3>
            <table class="subjects-table">
                <thead>
                    <tr>
                        <th>SUBJECT CODE</th>
                        <th>SUBJECT NAME</th>
                        <th>SECTION</th>
                        <th>DAYS</th>
                        <th>TIME</th>
                        <th>ROOM</th>
                        <th>UNITS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($minorSubjectsResult->num_rows > 0): ?>
                        <?php while ($row = $minorSubjectsResult->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['subject_code']); ?></td>
                                <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['section']); ?></td>
                                <td><?php echo htmlspecialchars($row['days']); ?></td>
                                <td><?php echo htmlspecialchars($row['time']); ?></td>
                                <td><?php echo htmlspecialchars($row['room']); ?></td>
                                <td><?php echo htmlspecialchars($row['units']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">No Minor Subjects Found</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
            </table>
        </div>
    </div>
    <!-- JavaScript -->
    <script>
        document.getElementById('hamburger').onclick = function() {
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
