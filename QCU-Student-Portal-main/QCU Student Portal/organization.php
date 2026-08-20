<!DOCTYPE html>
<php lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orgs and Clubs</title>
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <link rel="stylesheet" href="styles/orgstyles.css">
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
        

        <div class="section-title">Organizations</div>
        <div class="section-title">Academic</div>

        <!-- Start ng mga ORGS cards -->

        <div class="scrollable-section">
            
            <div class="card">
                <img src="images/Educ.jpg" alt="LIKHA Image" class="card-image">
                <div class="card-name">QCU College of Education</div>
                <div class="card-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a nisi in dolor lacinia euismod.</div>
                <button class="view-button" onclick="location.href='Likha.php'">View</button>
            </div>

                <div class="card">
                    <img src="images/LESIT.jpg" alt="LESIT Image" class="card-image">
                    <div class="card-name">QCU - League of Excellent Students in Information Technology</div>
                    <div class="card-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a nisi in dolor lacinia euismod.</div>
                    <button class="view-button" onclick="location.href='Likha.php'">View</button>
                </div>

                <div class="card">
                    <img src="images/LIKHA.jpg" alt="LIKHA Image" class="card-image">
                    <div class="card-name">QCU College of Education</div>
                    <div class="card-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a nisi in dolor lacinia euismod.</div>
                    <button class="view-button" onclick="location.href='Likha.php'">View</button>
                </div>

                <div class="card">
                    <img src="images/JPIA.jpg" alt="LIKHA Image" class="card-image">
                    <div class="card-name">Junior Philippine Institute of Accountants - QCU Chapter</div>
                    <div class="card-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a nisi in dolor lacinia euismod.</div>
                    <button class="view-button" onclick="location.href='Likha.php'">View</button>
                </div>

                <div class="card">
                    <img src="images/Ece.jpg" alt="LIKHA Image" class="card-image">
                    <div class="card-name">Institute of Electronics Engineers of the Philippines - QCU Student Chapter</div>
                    <div class="card-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a nisi in dolor lacinia euismod.</div>
                    <button class="view-button" onclick="location.href='Likha.php'">View</button>
                </div>

                <div class="card">
                    <img src="images/IE.jpg" alt="LIKHA Image" class="card-image">
                    <div class="card-name">PIIE ORSP QCU Student Chapter</div>
                    <div class="card-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a nisi in dolor lacinia euismod.</div>
                    <button class="view-button" onclick="location.href='Likha.php'">View</button>
                </div>

                <div class="card">
                    <img src="images/Entrep.jpg" alt="LIKHA Image" class="card-image">
                    <div class="card-name">QCU Young Entrepreneurs Society</div>
                    <div class="card-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a nisi in dolor lacinia euismod.</div>
                    <button class="view-button" onclick="location.href='Likha.php'">View</button>
                </div>

                <div class="card">
                    <img src="images/JMA.jpg" alt="LIKHA Image" class="card-image">
                    <div class="card-name">Junior Management Accountant Executives - QCU</div>
                    <div class="card-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a nisi in dolor lacinia euismod.</div>
                    <button class="view-button" onclick="location.href='Likha.php'">View</button>
                </div>

                <!-- Add more cards here motherfuker-->
        </div>
              

        <!-- Non-Academic Section -->
        <div class="section-title">Non-Academic</div>
        <div class="scrollable-section">

            <div class="card">
                <img src="images/LIKHA.jpg" alt="LIKHA Image" class="card-image">
                <div class="card-name">QCU Creative Student Society - LIKHA Production</div>
                <div class="card-description">
                    The QCU CSS - LIKHA Productions is an effective and efficient student organization of student artists.
                </div>
                <button class="view-button" onclick="location.href='Likha.php'">View</button>
            </div>

            <div class="card">
                <img src="images/TheQCU.jpg" alt="The QCU Times Publication Image" class="card-image">
                <div class="card-name">The QCU Times Publication</div>
                <div class="card-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a nisi in dolor lacinia euismod.</div>
                <button class="view-button" onclick="location.href='Likha.php'">View</button>
            </div>

            <div class="card">
                <img src="images/SSC.jpg" alt="QCU SSC Image" class="card-image">
                <div class="card-name">QCU Supreme Student Council</div>
                <div class="card-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a nisi in dolor lacinia euismod.</div>
                <button class="view-button" onclick="location.href='Likha.php'">View</button>
            </div>

            <!-- add cards here bitch -->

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
                hamburger.innerphp = '&#10006;';
                showSidebarText(true);
            } else {
                sidebar.style.width = '60px';
                mainContent.style.marginLeft = '60px';
                hamburger.innerphp = '&#9776;';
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
        window.location.href = "index.php"; // Replace with your actual logout URL
    }
}

    </script>
</body>
</php>
