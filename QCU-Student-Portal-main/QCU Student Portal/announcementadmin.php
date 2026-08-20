<?php
    include('dbconnection.php');

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post-announcement'])) {
        // Retrieve the form inputs
        $title = $_POST['title'];
        $source = $_POST['source'];
        $body = $_POST['body'];
        $date = $_POST['date'];  // Retrieve the date
        $studentId = isset($_POST['student_id']) ? $_POST['student_id'] : null;

        // Prepare the SQL query
        $query = "INSERT INTO announcement (Student_Number, title, body, source,  date) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);

        // Bind the parameters
        $stmt->bind_param('sssss', $studentId, $title, $source, $body, $date);

        // Execute the query and check if it was successful
        if ($stmt->execute()) {
            echo "<script>alert('Announcement posted successfully!');</script>";
        } else {
            echo "<script>alert('Error posting the announcement.');</script>";
        }

        // Close the statement
        $stmt->close();
    }

    // Close the database connection
    $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements</title>
    <link rel="stylesheet" href="styles/announcementadmin.css">
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
            <span>(Registrar)Admin - Manage Announcements</span>
        </div>
    </div>

    <section id="announcement-display-section">
        <!-- Announcement Form (For Posting New Announcements) -->
        <section id="announcement-form-section">
        <form id="announcement-form" method="POST" action="announcementadmin.php">
    <div class="form-group">
        <label for="announcement-title">Announcement Title</label>
        <input type="text" id="announcement-title" name="title" placeholder="Announcement Title" required>
    </div>

    <div class="form-group">
        <label for="announcement-content">Announcement Source</label>
        <textarea id="announcement-content" name="source" placeholder="Announcement Source" required></textarea>
    </div>

    <div class="form-group">
        <label for="announcement-body">Announcement Body</label>
        <textarea id="announcement-body" name="body" placeholder="Announcement Body" required></textarea>
    </div>

    <div class="form-group">
        <label for="date">Date</label>
        <input type="text" id="date" name="date" required>
    </div>

    <div class="form-group">
        <label for="search-student">Student ID</label>
        <input type="text" id="search-student" name="student_id" placeholder="Student ID" pattern="^$|^\d{2}-\d{4}$" title="Student ID should be in the format 00-0000, or leave it blank to send to all students.">
    </div>

    <button type="submit" name="post-announcement">Post Announcement</button>
</form>
        </section>
    </section>
</body>
</html>
