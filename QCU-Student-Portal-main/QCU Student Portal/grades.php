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
$sql = "SELECT Student_Number, year, sem, type, subject_code, subject_name, professor, unit, grade, remark 
        FROM grades    
        WHERE Student_Number = ? AND year = ? AND sem = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $studentNumber, $schoolYear, $semester);
$stmt->execute();
$result = $stmt->get_result();

// Create arrays to store major and minor subjects
$majorSubjects = [];
$minorSubjects = [];
while ($row = $result->fetch_assoc()) {
    if ($row['type'] == 'mid') {
        $majorSubjects[] = $row;
    } elseif ($row['type'] == 'final') {
        $minorSubjects[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <link rel="stylesheet" href="styles/grades.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Student Grades</title>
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
                <span>GRADES</span>
            </div>
            
            <!-- Dropdowns for AY/SY and Semester -->
            <form action="" method="POST">
                <div class="dropdown-section">
                    <div class="dropdown-group">
                        <label for="ay">AY / SY:</label>
                        <select name="school_year" id="ay">
                            <option value="2023-2024" <?= $schoolYear == '2023-2024' ? 'selected' : '' ?>>2023-2024</option>
                            <option value="2024-2025" <?= $schoolYear == '2024-2025' ? 'selected' : '' ?>>2024-2025</option>
                        </select>
                    </div>
                    <div class="dropdown-group">
                        <label for="semester">Semester:</label>
                        <select  name="semester" id="semester">
                            <option value="1st" <?= $semester == '1st' ? 'selected' : '' ?>>1st Semester</option>
                            <option value="2nd" <?= $semester == '2nd' ? 'selected' : '' ?>>2nd Semester</option>
                        </select>
                    </div>
                    <button type="submit">Submit</button>
                </div>
            </form>
        </div>

        <!-- Major Subjects Table -->
        <div class="table-section">
            <div class="table-container">
                <h3>Mid term</h3>
                <table class="subjects-table">
                    <thead>
                        <tr>
                            <th>Subject Code</th>
                            <th>Subject Name</th>
                            <th>Professor</th>
                            <th>Units</th>
                            <th>Grades</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($majorSubjects as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['subject_code']) ?></td>
                                <td><?= htmlspecialchars($row['subject_name']) ?></td>
                                <td><?= htmlspecialchars($row['professor']) ?></td>
                                <td><?= htmlspecialchars($row['unit']) ?></td>
                                <td><?= htmlspecialchars($row['grade']) ?></td>
                                <td><?= htmlspecialchars($row['remark']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Minor Subjects Table -->
        <div class="table-section">
            <div class="table-container">
                <h3>Final Term</h3>
                <table class="subjects-table">
                    <thead>
                        <tr>
                            <th>Subject Code</th>
                            <th>Subject Name</th>
                            <th>Professor</th>
                            <th>Units</th>
                            <th>Grades</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($minorSubjects as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['subject_code']) ?></td>
                                <td><?= htmlspecialchars($row['subject_name']) ?></td>
                                <td><?= htmlspecialchars($row['professor']) ?></td>
                                <td><?= htmlspecialchars($row['unit']) ?></td>
                                <td><?= htmlspecialchars($row['grade']) ?></td>
                                <td><?= htmlspecialchars($row['remark']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('hamburger').onclick = function() {
            var sidebar = document.getElementById('sidebar');
            var mainContent = document.getElementById('main-content');
            var hamburger = document.getElementById('hamburger');

            if (sidebar.style.width === '60px') {
                sidebar.style.width = '250px';
                mainContent.style.marginLeft = '250px';
                hamburger.innerHTML = '&#9776;';
            } else {
                sidebar.style.width = '60px';
                mainContent.style.marginLeft = '60px';
                hamburger.innerHTML = '&#9776;';
            }
        };
    </script>
</body>
</html>
