<?php
include('dbconnection.php');

$subjects = [];
$subjectSearch = "";
$studentId = ""; // Variable to hold Student ID for the subject

// Handle subject search
if (isset($_POST['searchSubject'])) {
    if (isset($_POST['subjectSearch']) && !empty($_POST['subjectSearch'])) {
        $subjectSearch = $_POST['subjectSearch'];
        
        // Query subjects based exactly on Student_Number
        $query = "SELECT * FROM subjects WHERE Student_Number = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $subjectSearch);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $subjects[] = $row;
            }
        } else {
            // Alert if no results are found
            echo "<script>alert('No subjects found for the provided Student Number.');</script>";
        }
    } else {
        // Alert if the search field is empty
        echo "<script>alert('Please enter a Student Number to search.');</script>";
    }
}

// Handle Save and Delete
if (isset($_POST['saveData'])) {
    // **Delete selected subjects**
    if (isset($_POST['deleteSubjects']) && !empty($_POST['deleteSubjects'])) {
        $deleteSubjects = $_POST['deleteSubjects']; // Array of Student_Numbers to delete
        foreach ($deleteSubjects as $studentNumber) {
            $deleteQuery = "DELETE FROM subjects WHERE Student_Number = ?";
            $deleteStmt = $conn->prepare($deleteQuery);
            $deleteStmt->bind_param('s', $studentNumber);
            $deleteStmt->execute();
        }
        // Alert for successful deletion
        echo "<script>alert('Selected subjects have been successfully deleted.');</script>";
    }

    // General save success alert
    echo "<script>alert('Save successful!');</script>";
}


    // **Update existing subjects**
    if (isset($_POST['subjects'])) {
        $allUpdatesSuccessful = true; // Flag to track update success
    
        foreach ($_POST['subjects'] as $studentNumber => $subject) {
            $query = "UPDATE subjects SET 
                        Subject_type = ?, year = ?, sem = ?, subject_code = ?, subject_name = ?, section = ?, 
                        days = ?, time = ?, room = ?, units = ? 
                      WHERE Student_Number = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param(
                'sssssssssss', 
                $subject['Subject_type'], $subject['year'], $subject['sem'], $subject['subject_code'],
                $subject['subject_name'], $subject['section'], $subject['days'], $subject['time'],
                $subject['room'], $subject['units'], $studentNumber
            );
            
            if ($stmt->execute()) {
                // If update is successful
                echo "<script>alert('Subject for Student Number $studentNumber has been successfully updated.');</script>";
            } else {
                // If update fails
                $allUpdatesSuccessful = false;
                echo "<script>alert('Failed to update subject for Student Number $studentNumber.');</script>";
            }
        }
    
        // Alert if all updates are successful
        if ($allUpdatesSuccessful) {
            echo "<script>alert('All subjects have been successfully updated.');</script>";
        } else {
            echo "<script>alert('Some subjects could not be updated.');</script>";
        }
    }

    // **Add new subject**
// Handle Add Subject
if (isset($_POST['addSubject'])) {
    if (!empty($_POST['studentId'])) {
        $studentId = $_POST['studentId'];
        $newSubject = $_POST['newSubject'];

        $query = "INSERT INTO subjects (Student_Number, Subject_type, year, sem, subject_code, subject_name, section, days, time, room, units)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param(
            'sssssssssss', 
            $studentId, 
            $newSubject['Subject_type'], 
            $newSubject['year'], 
            $newSubject['sem'], 
            $newSubject['subject_code'], 
            $newSubject['subject_name'], 
            $newSubject['section'], 
            $newSubject['days'], 
            $newSubject['time'], 
            $newSubject['room'], 
            $newSubject['units']
        );
        
        if ($stmt->execute()) {
            echo "<script>alert('Subject added successfully');</script>";
        } else {
            echo "<script>alert('Failed to add subject: " . $stmt->error . "');</script>";
        }
    } else {
        echo "<script>alert('Student ID is required to add a subject');</script>";
    }
}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects</title>
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <link rel="stylesheet" href="styles/subjectsadmin.css">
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
            <span>(Registrar)Admin - Manage SUBJECTS</span>
        </div>
    </div>

    <!-- Subject Search Section -->
    <div class="search-section">
        <form method="POST" action="">
            <input type="text" name="subjectSearch" placeholder="Search Student Number" value="<?php echo $subjectSearch; ?>" oninput="searchStudent()">
            <button type="submit" name="searchSubject">Search</button>
        </form>
    </div>

    <!-- Tables Section -->
    <div class="table-section">
    <div class="table-container">
        <h3>Subjects</h3>
        <form method="POST" action="">
            <table class="subjects-table">
                <thead>
                    <tr>
                        <th>SUBJECT TYPE</th>
                        <th>AY</th>
                        <th>SEMESTER</th>
                        <th>SUBJECT CODE</th>
                        <th>SUBJECT NAME</th>
                        <th>SECTION</th>
                        <th>DAYS</th>
                        <th>TIME</th>
                        <th>ROOM</th>
                        <th>UNITS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="subjectsBody">
                    <?php
                    if (count($subjects) > 0) {
                        foreach ($subjects as $subject) {
                            echo "<tr>";
                            echo "<td>
                                <select name='subjects[{$subject['Student_Number']}][Subject_type]' style='width: 100px;'>
                                <option value='Major'" . ($subject['Subject_type'] == 'major' ? " selected" : "") . ">Major</option>
                                <option value='Minor'" . ($subject['Subject_type'] == 'minor' ? " selected" : "") . ">Minor</option>
                                </select>
                            </td>";
                    
                            echo "<td>
                                    <select name='subjects[{$subject['Student_Number']}][year]' style='width: 90px;'>
                                    <option value='2023-2024'" . ($subject['year'] == '2023-2024' ? " selected" : "") . ">2023-2024</option>
                                    <option value='2024-2025'" . ($subject['year'] == '2024-2025' ? " selected" : "") . ">2024-2025</option>
                                    </select>
                                </td>";
                            
                            echo "<td>
                                    <select name='subjects[{$subject['Student_Number']}][sem]' style='width: 83px;'>
                                    <option value='1st'" . ($subject['sem'] == '1st' ? " selected" : "") . ">1st</option>
                                    <option value='2nd'" . ($subject['sem'] == '2nd' ? " selected" : "") . ">2nd</option>
                                    </select>
                                </td>";
                            echo "<td><input style='width: 120px; type='text' name='subjects[{$subject['Student_Number']}][subject_code]' value='{$subject['subject_code']}'></td>";
                            echo "<td><input style='width: 120px;  type='text' name='subjects[{$subject['Student_Number']}][subject_name]' value='{$subject['subject_name']}'></td>";
                            echo "<td><input style='width: 100px;  type='text' name='subjects[{$subject['Student_Number']}][section]' value='{$subject['section']}'></td>";
                            echo "<td><input style='width: 80px;  type='text' name='subjects[{$subject['Student_Number']}][days]' value='{$subject['days']}'></td>";
                            echo "<td><input style='width: 80px; type='text' name='subjects[{$subject['Student_Number']}][time]' value='{$subject['time']}'></td>";
                            echo "<td><input style='width: 110px;  type='text' name='subjects[{$subject['Student_Number']}][room]' value='{$subject['room']}'></td>";
                            echo "<td><input style='width: 50px;  type='text' name='subjects[{$subject['Student_Number']}][units]' value='{$subject['units']}'></td>";
                            // Add a checkbox to mark for deletion
                            echo "<td><input type='checkbox' name='deleteSubjects[]' value='{$subject['Student_Number']}'> Delete</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='10'>No subjects found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <button type="submit" name="saveData">Save</button>
        </form>
    </div>
</div>

<div class="add-subject-form" style='margin-left: 20px;'>
    <h3>Add New Subject</h3>
    <form method="POST" action="">
        <!-- Capture the Student_Number from the search bar -->
        <input type="text" name="studentId" pattern="\d{2}-\d{4}" title="Student Number must be in the format 00-0000" placeholder="Enter Student ID" required>
        <select name="newSubject[Subject_type]" required>
            <option value="" disabled selected>Select Subject Type</option>
            <option value="major">Major</option>
            <option value="minor">Minor</option>
        </select>
        <select name="newSubject[year]" required>
            <option value="" disabled selected>Select Academic Year</option>
            <option value="2023-2024">2023-2024</option>
            <option value="2024-2025">2024-2025</option>
        </select>
        <select name="newSubject[sem]" required>
            <option value="" disabled selected>Select Semester</option>
            <option value="1st">1st</option>
            <option value="2nd">2nd</option>
        </select>
        <input type="text" name="newSubject[subject_code]" placeholder="Subject Code" required>
        <input type="text" name="newSubject[subject_name]" placeholder="Subject Name" required>
        <input type="text" name="newSubject[section]" placeholder="Section" required>
        <input type="text" name="newSubject[days]" placeholder="Days" required>
        <input type="text" name="newSubject[time]" placeholder="Time" required>
        <input type="text" name="newSubject[room]" placeholder="Room" required>
        <input type="number" name="newSubject[units]" placeholder="Units" required>
        <button type="submit" name="addSubject">Add Subject</button>
    </form>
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
