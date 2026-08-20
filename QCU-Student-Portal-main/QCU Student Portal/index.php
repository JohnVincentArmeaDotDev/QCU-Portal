<?php
session_start();
include('dbconnection.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['student_Number'];
    $password = $_POST['pass'];

    // Prepare SQL to fetch the student data
    $sql = "SELECT id, pass, Student_Number, role FROM student_account WHERE Student_Number = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if student number exists
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc(); 

        // Simple password verification (if stored password matches entered password)
        if ($password === $user['pass']) {
            // Password is correct, create session and redirect to dashboard
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['Student_Num'] = $user['Student_Number']; 
            $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'student') {
                  header("Location: dashboard.php"); // Redirect to student dashboard
                  exit;
                } elseif ($user['role'] === 'admission') {
                    header("Location: addaccount.php"); // Redirect to admin dashboard
                    exit;
                } 
                elseif ($user['role'] === 'registrar') {
                  header("Location: admin_registrar_dashboard.php"); // Redirect to admin dashboard
                  exit;
                }
                elseif ($user['role'] === 'faculty') {
                  header("Location: dashboardadmin_faculty.php"); // Redirect to admin dashboard
                  exit;
                }
                elseif ($user['role'] === 'sasd') {
                  header("Location: likhaadmin.html"); // Redirect to admin dashboard
                  exit;
                }
          else {
              // Default redirect or error
              $error = "Invalid role.";
          }
      } else {
          // Password doesn't match
          $error = "Invalid number or password.";
      }
  } else {
      // Student number doesn't exist
      $error = "Invalid number or password.";
  
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles/styles.css">
  <link rel="icon" href="images/qculogo.png" type="image/x-icon">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <title>QCU ONLINE PORTAL</title>
  <style>
    /* Modal styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 1;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
      background-color: #fefefe;
      margin: 15% auto;
      padding: 20px;
      border: 1px solid #888;
      width: 80%;
      max-width: 500px;
      border-radius: 5px;
      position: relative;
    }

    .close {
      color: #aaa;
      float: right;
      font-size: 28px;
      font-weight: bold;
      cursor: pointer;
    }

    .close:hover,
    .close:focus {
      color: black;
      text-decoration: none;
      cursor: pointer;
    }

    .contact-info {
      margin-top: 20px;
    }

    .contact-info h3 {
      margin-bottom: 15px;
      color: #333;
    }

    .contact-info p {
      margin: 10px 0;
      line-height: 1.6;
    }
  </style>
</head>

<body class="login-2">
  <header>
    <div class="header-container">
      <img src="images/QCU LOGO.png" alt="qcu logo" class="qculogo">
      <h1>QUEZON CITY UNIVERSITY STUDENT ONLINE PORTAL</h1>
      <img src="images/QC LOGO.png" alt="qc logo" class="qclogo">
    </div>
  </header>

  <main>
    <div class="greetings">
      <h2 id="welcome">WELCOME ISKOLAR NG BAYAN!</h2>
    </div>

    <form method="POST" action="">
      <div class="login-container">
        <div class="email">
          <input type="text" name="student_Number" placeholder="Student Number" maxlength="50" required>
        </div>

        <div class="password">
          <input type="password" name="pass" id="pass" placeholder="Password" maxlength="50" required>
        </div>

        <div class="password-error">
          <input type="checkbox" onclick="showPassword()"> Show Password
        </div>

        <div class="login">
          <button type="submit">Login</button>
        </div>
        
        <a href="#" id="forgotPasswordLink">Forgot Password?</a>
      </div>
    </form>
  </main>

  <!-- Popup Message -->
  <div id="popup" class="popup">
    <div class="popup-content">
      <span class="close-btn" id="closePopup">&times;</span>
      <h2>Forgot Password?</h2>
      <p>If you have forgotten your password, please email:</p>
      <ul style="text-align: left;">
        <li><strong>QCU Admission Office - admission@qcu.edu.ph</strong></li>
      </ul>
      <p>You can also visit the main branch office at:</p>
      <address>
        Quezon City University Main Campus<br>
        San Bartolome, Novaliches, Quezon City<br>
        Philippines
      </address>
    </div>
  </div>

  <script>
    // Get elements
    const forgotPasswordLink = document.getElementById('forgotPasswordLink');
    const popup = document.getElementById('popup');
    const closePopup = document.getElementById('closePopup');
  
    // Show popup
    forgotPasswordLink.addEventListener('click', (e) => {
      e.preventDefault(); // Prevent default link behavior
      popup.style.display = 'flex';
    });
  
    // Close popup
    closePopup.addEventListener('click', () => {
      popup.style.display = 'none';
    });
  
    // Close popup when clicking outside the popup content
    window.addEventListener('click', (e) => {
      if (e.target === popup) {
        popup.style.display = 'none';
      }
    });
  </script>
  
  <style>
    .popup {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
    }

    .popup-content {
      background-color: white;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
      width: 300px;
      position: relative;
    }

    .close-btn {
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 20px;
      cursor: pointer;
    }
  </style>

  <script>
    // Show password function
    function showPassword() {
      var passwordInput = document.getElementById("pass");
      if (passwordInput.type === "password") {
        passwordInput.type = "text";
      } else {
        passwordInput.type = "password";
      }
    }

    <?php if (!empty($error)) { ?>
      Swal.fire({
        icon: 'error',
        title: 'Login Failed',
        text: '<?php echo $error; ?>',
        confirmButtonText: 'Try Again'
      });
    <?php } ?>
      
  </script>
</body>

</html>
