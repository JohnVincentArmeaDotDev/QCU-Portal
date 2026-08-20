<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Dashboard</title>
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <!-- Link to External CSS -->
    <link rel="stylesheet" href="styles/dashboardadmin.css">
    <!-- Font Awesome CDN -->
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
        <a href="javascript:void(0);" onclick="confirmLogout()">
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
                <span>(Registrar)Admin Dashboard</span>
            </div>
        </div>

            <!-- Content -->
            <section class="grid-container">
                <div class="grid-item"><a href="subjectsadmin.php">SUBJECTS</a></div>
                <div class="grid-item"><a href="gradesadmin.php">GRADES</a></div>
                <div class="grid-item"><a href="announcementadmin.php">ANNOUNCEMENTS</a></div>
                <div class="grid-item"><a href="requirementsadmin.php">REQUIREMENTS</a></div>
                <div class="grid-item"><a href="profileadmin.php">STUDENT PROFILE</a></div>
                <div class="grid-item"><a href="accountsummary.php">ACCOUNT SUMMARY</a></div>
                
            </section>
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
