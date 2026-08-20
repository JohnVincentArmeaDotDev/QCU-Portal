<?php
    session_start();

    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit();
    }   
    
    $user_id = $_SESSION['user_id'];
    $studentNumber = $_SESSION['Student_Num']; 

        include('dbconnection.php');

        // Query to fetch announcements based on student number
        $sql = "SELECT title, body, source, date 
        FROM announcement 
        WHERE student_number = ?
        ORDER BY date DESC"; // Replace 'student_number' with the correct column name in your database

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $studentNumber); // Bind student number to the query
        $stmt->execute();
        $result = $stmt->get_result();

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements</title>
    <link rel="stylesheet" href="styles/announce.css">
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<body>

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
 
    <!-- Main content -->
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
            <span>Announcements</span>
        </div>

 <!-- Announcements Section -->
 <section id="announcement-section">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="announcement">';
                echo '<h2>' . htmlspecialchars($row['title']) . '</h2>'; // Title
                echo '<h3>' . htmlspecialchars($row['source']) . '</h3>'; // Subtitle
                echo '<p>' . nl2br(htmlspecialchars($row['body'])) . '</p>'; // Body
                echo '<span class="announcement-date">' . htmlspecialchars($row['date']) . '</span>'; // Date
                echo '</div>';
            }
        } else {
            echo '<p>No announcements available at the moment.</p>';
        }
        ?>
    </section>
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


