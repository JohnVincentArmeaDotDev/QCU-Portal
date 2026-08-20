<?php
// Include the database connection
include('dbconnection.php');

// Start session to store the message
session_start();

// Function to add a user
function addUser($conn, $role, $password, $student_number) {
    // Validate the student number format (e.g., 00-0000)
    if (preg_match('/^\d{2}-\d{4}$/', $student_number)) {
        // Insert the new user into the database
        $sql = "INSERT INTO student_account (Student_Number, role, pass) VALUES ('$student_number', '$role', '$password')";

        if (mysqli_query($conn, $sql)) {
            return 'success'; // Return 'success' when the operation is successful
        } else {
            return 'error: ' . mysqli_error($conn); // Return error message if something goes wrong
        }
    } else {
        // Return error if the student number format is invalid
        return 'Error: Invalid student number format. Please use the format 00-0000.';
    }
}

// Check if the form is submitted
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
    // Get form data
    $role = $_POST['role'];
    $password = $_POST['password'];
    $student_number = $_POST['Student-number'];

    // Call the addUser function and capture the message
    $message = addUser($conn, $role, $password, $student_number);
    
    // Store the message in the session
    $_SESSION['message'] = $message;
    
    // Redirect to the same page to prevent resubmission on page refresh
    if ($message == 'success') {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}
?>

        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Student Profile</title>
            <link rel="stylesheet" href="Styles/edituser.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>
        <body>
            <header style="background-image: url('Styles/Cover.jpg');">
                <img class="logo-left" src="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" alt="Left Logo">
                <div class="header-text">
                    <span class="yellow">IBANG KLASE</span> <span class="red">SA</span> <span class="white">KYUSIYU!</span>
                </div>
                <img class="logo-right" src="https://2.bp.blogspot.com/--SSWF51xibo/WrqB3-Sw71I/AAAAAAAAEYs/uGRcueOJh8wNQo9BJKq4DLOQCzGMPpcXwCLcBGAs/s1600/Quezon%2BCity%2BMunicipal%2BSeal%2BPhilippines.png" alt="Logo">
            </header>


            <div class="sidebar-item" data-text="Logout" style="position: absolute; bottom: 10px; left: 10px; z-index: 1000;">
            <a href="javascript:void(0);" onclick="confirmLogout()">

                    <div class="icon"><i class="fa-solid fa-right-from-bracket" style="font-size: 35px; color: black;"></i></div>
                </a>
            </div>


            <div class="title-section"> 
                <div class="title-box">
                    <span>ADD/EDIT Account</span>
                </div>
            </div>
            <div class="container">
                <main>
                    <h2 id="form-title">Add User</h2>
                    <!-- Form for adding or editing user -->
                    <form id="user-form" method="POST" action="">
    <div id="admin-id-group">
        <label for="admin-id">User ID:</label>
        <input type="text" id="Student-number" name="Student-number" placeholder="Enter ID number (e.g., 00-0000)"  required>
    </div>
    <br>

    <label for="password">Password:</label>
    <div class="password-container">
        <input type="password" id="password" name="password" placeholder="Enter password"  minlength="6" required>
        <button type="button" class="show-password-btn" onclick="togglePassword()">👁️</button>
    </div>
    <br>

    <label for="role">Role:</label>
    <select id="role" name="role" onchange="toggleAdminID()">
        <option value="student">Student</option>
        <option value="admission">Admission</option>
        <option value="registrar">Registrar</option>
        <option value="faculty">Faculty</option>
        <option value="sasd">SASD</option>
    </select>
    <br>  <br>

    <!-- Add the missing Student-number input field -->

    <button type="submit" name="add" class="btn btn-add-user">Add User</button>
</form>
                        <a href="edit_account.php">
                            <button class="btn btn-switch">Switch Mode</button>
                        </a>
                </main>
                <footer>
                    <p>&copy; 2024 Student Profile. All rights reserved.</p>
                </footer>
            </div>

            <script>    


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

    <?php if (isset($_SESSION['message'])) { ?>
    Swal.fire({
        icon: '<?php echo (strpos($_SESSION['message'], 'Error') === false) ? 'success' : 'error'; ?>',
        title: '<?php echo (strpos($_SESSION['message'], 'Error') === false) ? 'Success!' : 'Oops!'; ?>',
        text: '<?php echo $_SESSION['message']; ?>',
        showConfirmButton: true
    });
    // Clear the message from session after displaying
    <?php unset($_SESSION['message']); ?>
<?php } ?>

    // Password visibility toggle function
    function togglePassword() {
        var passwordField = document.getElementById('password');
        var type = passwordField.type === "password" ? "text" : "password";
        passwordField.type = type;
    }
</script>

        </body>
        </html>



