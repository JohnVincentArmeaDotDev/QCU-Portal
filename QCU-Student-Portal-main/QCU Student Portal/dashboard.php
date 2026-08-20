<?php
    session_start();

    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit();
    }   
    
    $user_id = $_SESSION['user_id'];
    $studentNumber = $_SESSION['Student_Num']; 

    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <!-- Link to External CSS -->
    <link rel="stylesheet" href="styles/dashboard.css">
    <!-- Font Awesome CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                <span>Dashboard</span>
            </div>
        </div>

            <!-- Content -->
            <section class="grid-container">
                <div class="grid-item"><img src="#" alt=""><a href="profile.php">PROFILE</a></div>
                <div class="grid-item"><a href="subjects.php">SUBJECTS</a></div>
                <div class="grid-item"><a href="grades.php">GRADES</a></div>
                <div class="grid-item"><a href="account.php">ACCOUNT SUMMARY</a></div>
                <div class="grid-item"><a href="announcements.php">ANNOUNCEMENTS</a></div>
                <div class="grid-item"><a href="organization.php">ORGANIZATIONS AND CLUBS</a></div>
                <div class="grid-item"><a href="requirements.php">REQUIREMENTS</a></div>
            </section>
        </div>

        

        <footer>
            <div class="left-links">
                <a href="campuses.php">ABOUT US</a>
            </div>

            <!-- Link to open the popup -->
<div class="right-link">
    <a href="#" id="contactLink">CONTACT QUEZON CITY UNIVERSITY</a>
</div>

<!-- Modal (popup) -->
<div id="contactModal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <div class="contact-info">
            <h3>Contact Quezon City University</h3>
            <p><strong>Main Campus:</strong><br>
                673 Quirino Highway, San Bartolome, Novaliches, Quezon City
            </p>
            <p><strong>Phone:</strong><br>
                8806-3470
            </p>
            <p><strong>Email:</strong><br>
                registrar@qcu.edu.ph<br>
                admission@qcu.edu.ph
            </p>
            <p><strong>Office Hours:</strong><br>
                Monday to Friday: 8:00 AM - 5:00 PM
            </p>
        </div>
    </div>
</div>

        </footer>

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

        // Get the modal
var modal = document.getElementById("contactModal");

// Get the link that opens the modal
var contactLink = document.getElementById("contactLink");

// Get the <span> element that closes the modal
var closeBtn = document.getElementsByClassName("close-btn")[0];

// When the user clicks the link, open the modal
contactLink.onclick = function(event) {
  event.preventDefault(); // Prevent the default link action
  modal.style.display = "block";
}

// When the user clicks on <span> (x), close the modal
closeBtn.onclick = function() {
  modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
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
