<?php
include('dbconnection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete']) && !isset($_POST['update'])) {
    $student_id = $_POST['student_id'] ?? '';
    $type = $_POST['type'] ?? '';
    $year = $_POST['year'] ?? '';
    $semester = $_POST['semester'] ?? '';
    $subject_code = $_POST['subject_code'] ?? '';
    $subject_name = $_POST['subject_name'] ?? '';
    $professor = $_POST['professor'] ?? '';
    $units = $_POST['units'] ?? '';
    $grades = $_POST['grades'] ?? '';
    $remarks = $_POST['remarks'] ?? '';

    if (empty($student_id) || empty($type) || empty($year) || empty($semester) || empty($subject_code) || empty($grades)) {
        die("Error: All required fields must be filled out.");
    }

    $sql = "INSERT INTO grades (Student_Number, type, year, sem, subject_code, Subject_name, professor, unit, grade, remark)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param(
            "ssssssssss",
            $student_id,
            $type,
            $year,
            $semester,
            $subject_code,
            $subject_name,
            $professor,
            $units,
            $grades,
            $remarks
        );
        if ($stmt->execute()) {
            echo "<script>alert('Grade added successfully!');</script>";
        } else {
            echo "Error adding grade: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Database error: " . $conn->error;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = $_POST['id'] ?? '';

    if (!empty($id)) {
        $sql = "DELETE FROM grades WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo "<script>alert('Grade deleted successfully!');</script>";
            } else {
                echo "Error deleting grade: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error preparing delete query: " . $conn->error;
        }
    } else {
        echo "Error: No valid ID provided for deletion.";
    }
}

$search_results = [];
if (isset($_GET['student_id'])) {
    $search_student_id = $_GET['student_id'];
    $sql = "SELECT * FROM grades WHERE Student_Number = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("s", $search_student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $search_results = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    } else {
        echo "Error preparing search query: " . $conn->error;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = $_POST['id'] ?? '';
    $type = $_POST['type'] ?? '';
    $year = $_POST['year'] ?? '';
    $semester = $_POST['sem'] ?? '';
    $subject_code = $_POST['subject_code'] ?? '';
    $subject_name = $_POST['subject_name'] ?? '';
    $professor = $_POST['professor'] ?? '';
    $units = $_POST['unit'] ?? '';
    $grades = $_POST['grade'] ?? '';
    $remarks = $_POST['remark'] ?? '';

    if (empty($id) || empty($type) || empty($year) || empty($semester) || empty($subject_code) || empty($grades)) {
        die("Error: All required fields must be filled out.");
    }

    $sql = "UPDATE grades SET 
            type = ?, 
            year = ?, 
            sem = ?, 
            subject_code = ?, 
            Subject_name = ?, 
            professor = ?, 
            unit = ?, 
            grade = ?, 
            remark = ? 
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param(
            "sssssssssi",
            $type,
            $year,
            $semester,
            $subject_code,
            $subject_name,
            $professor,
            $units,
            $grades,
            $remarks,
            $id
        );
        if ($stmt->execute()) {
            echo "<script>alert('Grade updated successfully!');</script>";
        } else {
            echo "Error updating grade: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing update query: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Link to External CSS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <link rel="stylesheet" href="styles/gradesadmin.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Student Grades</title>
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
            <span>(Registrar)Admin - Manage GRADES</span>
        </div>
        <form method="GET" action="gradesadmin.php">
        <input type="text" placeholder="Search Student ID" name="student_id" style="width: 150px; margin-left: 100px;" pattern="\d{2}-\d{4}" title="Student Number must be in the format 00-0000" required>
        <button type="submit" style="background-color: green;">Search</button>
    </form>
        
        <!-- Tables Section -->
        <div class="table-section">
            <div class="table-container">
                <h3>MIDTERM</h3>
                <table class="subjects-table" id="midtermTable">
                    <thead>
                        <tr>
                            <th>Term</th>
                            <th>year</th>
                            <th>Semester</th>
                            <th>Subject Code</th>
                            <th>Subject Name</th>
                            <th>Professor</th>
                            <th>Units</th>
                            <th>Grades</th>
                            <th>Remarks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="midterm-grades">
                    <?php if (!empty($search_results)): ?>
        <?php foreach ($search_results as $row): ?>
            <form method="POST" action="gradesadmin.php">
                <tr>
                    <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']) ?>">
                    <td>
                        <select style="width: 70px;" name="type" required>
                            <option value="mid" <?= ($row['type'] === 'mid') ? 'selected' : '' ?>>Mid</option>
                            <option value="final" <?= ($row['type'] === 'final') ? 'selected' : '' ?>>Final</option>
                        </select>
                    </td>
                    <td>
                        <select style="width: 110px;" name="year" required>
                            <option value="2023-2024" <?= ($row['year'] === '2023-2024') ? 'selected' : '' ?>>2023-2024</option>
                            <option value="2024-2025" <?= ($row['year'] === '2024-2025') ? 'selected' : '' ?>>2024-2025</option>
                        </select>
                    </td>
                    <td>
                        <select style="width: 70px;" name="sem" required>
                            <option value="1st" <?= ($row['sem'] === '1st') ? 'selected' : '' ?>>1st</option>
                            <option value="2nd" <?= ($row['sem'] === '2nd') ? 'selected' : '' ?>>2nd</option>
                        </select>
                    </td>
                    <td><input style="width: 110px;" type="text" name="subject_code" value="<?= htmlspecialchars($row['subject_code']) ?>"></td>
                    <td><input style="width: 110px;" type="text" name="subject_name" value="<?= htmlspecialchars($row['subject_name']) ?>"></td>
                    <td><input style="width: 110px;" type="text" name="professor" value="<?= htmlspecialchars($row['professor']) ?>"></td>
                    <td><input style="width: 65px;" type="number" name="unit" value="<?= htmlspecialchars($row['unit']) ?>"></td>
                    <td><input style="width: 70px;" type="text" name="grade" value="<?= htmlspecialchars($row['grade']) ?>"></td>
                    <td>
                        <select style="width: 70px;" name="remark" required>
                            <option value="Passed" <?= ($row['remark'] === 'Passed') ? 'selected' : '' ?>>Passed</option>
                            <option value="Not Passed" <?= ($row['remark'] === 'Not Passed') ? 'selected' : '' ?>>Not Passed</option>
                        </select>
                    </td>
                    <td>
                        <button type="submit" name="update" style="background-color: green; width: 70px;">Update</button>
                        <button type="submit" name="delete" style="background-color: red; width: 70px;" 
                                onclick="return confirm('Are you sure you want to delete this grade?')">Delete</button>
                    </td>
                </tr>
            </form>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="10">No records found for the given Student ID.</td>
        </tr>
    <?php endif; ?>
                    </tbody>
                </table>
                
            </div>
        </div>

        <div class="table-section">
            <div class="table-container">
                <h3>ADD GRADES</h3>
                <form action="gradesadmin.php" method="POST">
            <table class="subjects-table" id="addGradesTable">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Term</th>
                        <th>Year</th>
                        <th>Semester</th>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Professor</th>
                        <th>Units</th>
                        <th>Grades</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><input type="text" name="student_id" style="width: 110px;"  pattern="\d{2}-\d{4}" title="Student Number must be in the format 00-0000" placeholder="Enter Student ID" required></td>
                        <td>
                        <select name="type" style="width: 70px;" required>
                            <option value="mid">Mid</option>
                            <option value="final">Final</option>
                        </select>
                        </td>
                        <td>
                        <select name="year" style="width: 110px;" required>
                            <option value="2023-2024">2023-2024</option>
                            <option value="2024-2025">2024-2025</option>
                        </select>
                        </td>
                        <td>
                            <select name="semester" style="width: 70px;" required>
                                <option value="1st">1st</option>
                                <option value="2nd">2nd</option>
                            </select>
                        </td>
                        <td><input type="text" name="subject_code" style="width: 110px;" placeholder="Enter Code"  required></td>
                        <td><input type="text" name="subject_name" style="width: 110px;" placeholder="Enter Subject" required></td>
                        <td><input type="text" name="professor" style="width: 110px;" placeholder="Enter Professor" required></td>
                        <td><input type="number" name="units" style="width: 75px;" placeholder="Enter Units" min="0"></td>
                        <td><input type="text" name="grades" style="width: 100px;" placeholder="Enter Grade" required></td>
                        <td>
                            <select name="remarks" style="width: 85px;">
                                <option value="Passed">Passed</option>
                                <option value="Not Passed">Not Passed</option>
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>
            <button type="submit" style="background-color: green; width: 100px; margin-top: 10px;">Add Grades</button>
        </form>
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
