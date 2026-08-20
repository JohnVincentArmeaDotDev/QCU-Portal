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
    <link rel="icon" href="images/qculogo.png" type="image/x-icon">
    <link rel="stylesheet" href="styles/styles.css">
    <title>PROGRAM</title>
</head>

<body class="program">
    <header>
        <div class="container-program">
            <a href="campuses.php" class="goback-program">
                <img src="images/507257.png" alt="back" class="back-program" title="Go back to campus page">
            </a>
            <img src="images/qculogo.png" alt="qcu logo" class="qculogo-program">
            <h1 class="program-text">QUEZON CITY UNIVERSITY STUDENT ONLINE PORTAL</h1>
            <img src="images/qclogo.png" alt="qc logo" class="qclogo-program2">
        </div>
    </header>

    <main class="program-main">
        <div class="allprogram-container">
            <div class="collegesandprograms">COLLEGES/PROGRAMS</div>
            <ul class="programscontainer">
                <li class="businessadd"><a href="accountancy.php">COLLEGE OF BUSINESS ADMINISTRATION & ACCOUNTANCY</a></li>
                <li class="educ"><a href="education.php">COLLEGE OF EDUCATION</a></li>
                <li class="eng"><a href="engineering.php">COLLEGE OF ENGINEERING</a></li>
                <li class="it"><a href="computer.php">COLLEGE OF COMPUTER STUDIES</a></li>
            </ul>
        </div>
    </main>

</body>

</html>