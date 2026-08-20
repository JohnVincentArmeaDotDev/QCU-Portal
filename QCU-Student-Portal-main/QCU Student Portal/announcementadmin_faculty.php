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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<!-- Side Navbar -->

<div class="sidebar" id="sidebar">

    <div class="sidebar-item" data-text="Dashboard"><a href="dashboardadmin_faculty.php">
        <div class="icon"><i class="fas fa-tachometer-alt"></i></div> 
        <span class="sidebar-text">DASHBOARD</span></a>
    </div>
    
    <div class="sidebar-item" data-text="Subjects"><a href="subjectsadmin_faculty.php">
        <div class="icon"><i class="fas fa-book"></i></div> 
        <span class="sidebar-text">SUBJECTS</span></a>
    </div>
    
    <div class="sidebar-item" data-text="Announcements"><a href="announcementadmin_Faculty.php">
        <div class="icon"><i class="fas fa-bullhorn"></i></div>
        <span class="sidebar-text">ANNOUNCEMENTS</span></a>
    </div>
    
    
    <div class="sidebar-item" data-text="Grades"><a href="gradesadmin_faculty.php">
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
            <span>(Faculty)Admin - Manage Announcements</span>
        </div>
    </div>

    <section id="announcement-display-section">
        <!-- Announcement Form (For Posting New Announcements) -->
        <section id="announcement-form-section">
        <form id="announcement-form" method="POST" action="">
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
