<?php
// Include the database connection
include('dbconnection.php');

// Initialize an empty array to hold users
$users = [];

// Fetch users from the database
$sql = "SELECT Student_Number, role, pass FROM student_account"; 
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}

// Initialize user data for the selected user
$selected_user_data = [
    'Student_Number' => '',
    'role' => '',
    'pass' => ''
];

// Check if a user is selected from the dropdown
if (isset($_POST['select-user']) && !empty($_POST['select-user'])) {
    $selected_user_id = $_POST['select-user'];

    // Fetch the selected user's details
    $user_query = "SELECT Student_Number, role, pass FROM student_account WHERE Student_Number = '$selected_user_id'";
    $user_result = mysqli_query($conn, $user_query);
    if ($user_result && mysqli_num_rows($user_result) > 0) {
        $selected_user_data = mysqli_fetch_assoc($user_result);
    }
}


if (isset($_POST['edit'])) {
    if (!empty($_POST['original-id']) && !empty($_POST['admin-id']) && !empty($_POST['password']) && !empty($_POST['role'])) {
        $original_id = $_POST['original-id'];
        $admin_id = $_POST['admin-id'];
        $password = $_POST['password'];
        $role = $_POST['role'];

        $update_query = "UPDATE student_account SET Student_Number = '$admin_id', pass = '$password', role = '$role' WHERE Student_Number = '$original_id'";

        if (mysqli_query($conn, $update_query)) {
            // Redirect to the same page after successful update
            header("Location: edit_account.php?status=success");
            exit();
        } else {
            echo "<script>
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to update user details. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                  </script>";
        }
    }
}

// Check if the delete button is clicked (PHP will handle form submission)
if (isset($_POST['delete'])) {
    if (!empty($_POST['select-user'])) {
        $delete_user_id = $_POST['select-user'];

        $delete_query = "DELETE FROM student_account WHERE Student_Number = '$delete_user_id'";
        if (mysqli_query($conn, $delete_query)) {
            // Redirect to the same page after successful deletion
            header("Location: edit_account.php?status=deleted");
            exit();
        } else {
            echo "<script>
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to delete the user. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                  </script>";
        }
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
            <h2 id="form-title">Add/Edit User</h2>
            <!-- Form for adding or editing user -->
            <form id="user-form" method="POST" action="edit_account.php">
    <div id="select-user-group">
        <label for="select-user">Select User to Edit:</label>
        <select id="select-user" name="select-user" onchange="this.form.submit()">
            <option value="">Select User</option>
            <?php
                foreach ($users as $user) {
                    $selected = ($user['Student_Number'] == $selected_user_data['Student_Number']) ? 'selected' : '';
                    echo '<option value="' . $user['Student_Number'] . '" ' . $selected . '>' . 'ID Number: ' . $user['Student_Number'] . '</option>';
                }
            ?>
        </select>
    </div>
    <br>

    <div id="admin-id-group">
        <label for="admin-id">User ID:</label>
        <input type="text" id="admin-id" name="admin-id" value="<?php echo htmlspecialchars($selected_user_data['Student_Number']); ?>" placeholder="Enter ID number (e.g., 00-0000)" required>
        <input type="hidden" name="original-id" value="<?php echo htmlspecialchars($selected_user_data['Student_Number']); ?>">
    </div>
    <br>

    <label for="password">Password:</label>
    <div class="password-container">
        <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($selected_user_data['pass']); ?>" placeholder="Enter password" minlength="6" required>
        <button type="button" class="show-password-btn" onclick="togglePassword()">👁️</button>
    </div>
    <br>

    <label for="role">Role:</label>
    <select id="role" name="role">
        <option value="student" <?php echo ($selected_user_data['role'] == 'student') ? 'selected' : ''; ?>>Student</option>
        <option value="admission" <?php echo ($selected_user_data['role'] == 'admission') ? 'selected' : ''; ?>>Admission</option>
        <option value="registrar" <?php echo ($selected_user_data['role'] == 'registrar') ? 'selected' : ''; ?>>Registrar</option>
        <option value="faculty" <?php echo ($selected_user_data['role'] == 'faculty') ? 'selected' : ''; ?>>Faculty</option>
        <option value="sasd" <?php echo ($selected_user_data['role'] == 'sasd') ? 'selected' : ''; ?>>SASD</option>
    </select>
    <br><br>

    <button type="submit" name="edit" class="btn" style="background-color: green;" onclick="confirmEdit(event)">Edit User</button>
    <br>
    <button type="button" class="btn" style="background-color: red;" onclick="confirmDelete()">Delete User</button>
</form>
            <a href="addaccount.php">
                <button class="btn btn-switch" onclick="toggleMode()">Switch Mode</button>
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

        function togglePassword() {
            var passwordField = document.getElementById('password');
            var type = passwordField.type === "password" ? "text" : "password";
            passwordField.type = type;
        }

        function confirmDelete() {
        Swal.fire({
            title: 'Are you sure?',
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit the form for deletion
                const form = document.getElementById('user-form');
                const adminIdInput = document.getElementById('admin-id');
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'delete'; // Add a name to identify delete action
                input.value = adminIdInput.value;
                form.appendChild(input);
                form.submit();

                // Clear the form fields after submission
                document.getElementById('select-user').value = "";
                document.getElementById('admin-id').value = "";
                document.getElementById('password').value = "";
                document.getElementById('role').value = "student"; // Default role
            }
        });
    }

    function confirmEdit(event) {
    event.preventDefault(); // Prevent the default form submission
    Swal.fire({
            title: 'Are you sure?',
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Edit it!',
            cancelButtonText: 'No, cancel!',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit the form for deletion
                const form = document.getElementById('user-form');
                const adminIdInput = document.getElementById('admin-id');
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'edit'; // Add a name to identify delete action
                input.value = adminIdInput.value;
                form.appendChild(input);
                form.submit();

                // Clear the form fields after submission
            }
        });
}


    </script>
</body>
</html>
