<?php
include('dbconnection.php');
$results = [];
$student_id = "";
$add_success = "";
$add_error = "";
$update_success = "";
$update_error = "";
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['student_id'])) {
        // Fetch records for the entered student ID
        $student_id = $_POST['student_id'];
        
        $query = "SELECT * FROM account WHERE Student_Number = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $results[] = $row;
            }
        } else {
            $error = "No data found for Student ID: $student_id";
        }
    } elseif (isset($_POST['delete_id'])) {
        // Handle delete request
        $delete_id = $_POST['delete_id'];
        
        $delete_query = "DELETE FROM account WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_query);
        $delete_stmt->bind_param("i", $delete_id);

        if ($delete_stmt->execute()) {
            $success = "Record with ID $delete_id successfully deleted.";
        } else {
            $error = "Failed to delete the record.";
        }
    } elseif (isset($_POST['add_balance'])) {
        // Add new balance/dues
        $student_id_to_add = $_POST['student_id_to_add'];
        $student_account = $_POST['student_account'];
        $amount = $_POST['amount'];
        $date = $_POST['date'];
        $status = $_POST['status'];
        $year = $_POST['year'];
        $sem = $_POST['sem'];

        // Insert new record into the account table
        $add_query = "INSERT INTO account (Student_Number, student_account, amount, date, status, year, sem) 
                      VALUES (?, ?, ?, ?, ?, ?, ?)";
        $add_stmt = $conn->prepare($add_query);
        $add_stmt->bind_param("sssssss", $student_id_to_add, $student_account, $amount, $date, $status, $year, $sem);

        if ($add_stmt->execute()) {
            $add_success = "New balance/dues successfully added.";
        } else {
            $add_error = "Failed to add new balance/dues.";
        }
    } elseif (isset($_POST['update_balance'])) {
        // Update balance/dues
        $update_id = $_POST['update_id'];
        $student_account = $_POST['student_account'];
        $amount = $_POST['amount'];
        $date = $_POST['date'];
        $status = $_POST['status'];
        $year = $_POST['year'];
        $sem = $_POST['sem'];

        // Update existing record in the account table
        $update_query = "UPDATE account SET student_account = ?, amount = ?, date = ?, status = ?, year = ?, sem = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("ssssssi", $student_account, $amount, $date, $status, $year, $sem, $update_id);

        if ($update_stmt->execute()) {
            $update_success = "Balance/dues successfully updated.";
        } else {
            $update_error = "Failed to update balance/dues.";
        }
    }
}

// Add JavaScript alerts
if (!empty($add_success)) {
    echo "<script>alert('$add_success');</script>";
}
if (!empty($add_error)) {
    echo "<script>alert('$add_error');</script>";
}
if (!empty($update_success)) {
    echo "<script>alert('$update_success');</script>";
}
if (!empty($update_error)) {
    echo "<script>alert('$update_error');</script>";
}
if (!empty($success)) {
    echo "<script>alert('$success');</script>";
}
if (!empty($error)) {
    echo "<script>alert('$error');</script>";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Dashboard</title>
    <link rel="icon" href="https://qcu.edu.ph/wp-content/uploads/2021/10/cropped-qculogopng-1-copy-300x300.png" type="image/png">
    <!-- Link to External CSS -->
    <link rel="stylesheet" href="styles/accountsummary.css">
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
                <span>(Registrar)Admin - Manage Account Summary</span>
            </div>
        </div>
            <div class="container">
                <div class="header1">
                    <div class="balance-dues">
                        <span>BALANCE/DUES</span>
                    </div>
                </div>

                <form method="POST" action="">
                    <label for="student_id">Enter Student ID:</label>
                    <input type="text" name="student_id" id="student_id"  pattern="^$|^\d{2}-\d{4}$" title="Student ID should be in the format 00-0000." value="<?php echo htmlspecialchars($student_id); ?>" required>
                    <button type="submit" style="background-color: green;">Search</button>
                </form>

                <table>
                    <thead>
                        <tr>
                            <th>STUDENT ACCOUNT</th>
                            <th>AMOUNT</th>
                            <th>DATE</th>
                            <th>STATUS</th>
                            <th>YEAR</th>
                            <th>SEMESTER</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <form method="POST" action="">
                            <td>    
                                <input type="text" name="student_account" value="<?php echo htmlspecialchars($row['student_account']); ?>" style="width:182px;">
                            </td>
                            <td>
                                <input type="text" name="amount" value="<?php echo htmlspecialchars($row['amount']); ?>">
                            </td>
                            <td>
                                <input type="text" name="date" value="<?php echo htmlspecialchars($row['date']); ?>">
                            </td>
                            <td>
                            <select name="status" required>
                                <option value="Paid" <?php echo ($row['status'] === 'Paid') ? 'selected' : ''; ?>>Paid</option>
                                <option value="Not Paid" <?php echo ($row['status'] === 'Not Paid') ? 'selected' : ''; ?>>Not Paid</option>
                            </select>
                            </td>
                            <td>
                            <select name="year" required>
                                <option value="2023-2024" <?php echo ($row['year'] === '2023-2024') ? 'selected' : ''; ?>>2023-2024</option>
                                <option value="2024-2025" <?php echo ($row['year'] === '2024-2025') ? 'selected' : ''; ?>>2024-2025</option>
                            </select>
                            </td>
                            <td>
                            <select name="sem" required>
                                <option value="1st" <?php echo ($row['sem'] === '1st') ? 'selected' : ''; ?>>1st</option>
                                <option value="2nd" <?php echo ($row['sem'] === '2nd') ? 'selected' : ''; ?>>2nd</option>
                            </select>
                            </td>
                            <td>
                                    <input type="hidden" name="update_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="update_balance" style="background-color: green;">Update</button>
                            </td>
                            </form>

                            <form method="POST" action="">
                                <td>
                                    <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" style="background-color: red; color: white;">Delete</button>
                                </td>
                            </form>
                        </tr>   
                    <?php endforeach; ?>
                </tbody>
                
                </table>
                
                <br><br>
                <div class="header1">
                    <div class="balance-dues">
                        <span>ADD BALANCE/DUES</span>
                    </div>
                </div>

                <form method="POST" action="">
                    <table>
                        <thead>
                            <tr>
                                <th>STUDENT ID</th>
                                <th>STUDENT ACCOUNT</th>
                                <th>AMOUNT</th>
                                <th>DATE</th>
                                <th>STATUS</th>
                                <th>YEAR</th>
                                <th>SEMESTER</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="student_id_to_add"  placeholder="Student ID" pattern="^$|^\d{2}-\d{4}$" title="Student ID should be in the format 00-0000." style="width:120px;"></td>
                                <td><input type="text" name="student_account" placeholder="Student Account" required style="width:182px;"></td>
                                <td><input type="text" name="amount" placeholder="Amount" required></td>
                                <td><input type="text"  name="date" placeholder="Date" required></td>
                                <td>
                                    <select name="status" required style="width:120px;">
                                        <option value="Paid">Paid</option>
                                        <option value="Not Paid">Not Paid</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="year" required>
                                        <option value="2023-2024">2023-2024</option>
                                        <option value="2024-2025">2024-2025</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="sem" required style="width:100px;">
                                        <option value="1st">1st</option>
                                        <option value="2nd">2nd</option>
                                    </select>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <button type="submit" name="add_balance" style="background-color: green;">Add</button>
                </form>

                <?php if ($add_success): ?>
                    <div style="color: green;"><?php echo $add_success; ?></div>
                <?php elseif ($add_error): ?>
                    <div style="color: red;"><?php echo $add_error; ?></div>
                <?php endif; ?>

                <div class="footer">
                    <p>
                        <div class="footer-top">FOR PAYMENT SETTLEMENT (if there is any):<br></div>   
                        Please visit the Registrar's Office on the 2nd floor of the San Bartolome Campus (Main Campus) located at 673 Quirino Highway, Novaliches, Quezon City, Metro Manila.
                    </p>
                </div>
            </div>
        </div>
    </div>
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
