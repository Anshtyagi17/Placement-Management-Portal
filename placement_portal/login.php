<?php
session_start();
require_once 'config.php';
$error = '';
$role = isset($_GET['role']) ? $_GET['role'] : 'student';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];
    $login_role = $_POST['role'];
    // Admin login
    if($login_role == 'admin') {
        
        $sql = "SELECT * FROM admin WHERE username = '$username'";
        $result = mysqli_query($conn, $sql);
        
        if(mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            if(password_verify($password, $row['password'])) {
                $_SESSION['admin_id'] = $row['admin_id'];
                $_SESSION['admin_username'] = $row['username'];
                header("location: admin/dashboard.php");
                exit();
            } else {
                $error = "Invalid password";
            }
        } else {
            $error = "Admin not found";
        }
    }
     // Student login
    elseif($login_role == 'student') {
        $sql = "SELECT * FROM students WHERE email = '$username' OR roll_no = '$username'";
        $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            if(password_verify($password, $row['password'])) {
                $_SESSION['student_id'] = $row['student_id'];
                $_SESSION['student_name'] = $row['name'];
                $_SESSION['student_email'] = $row['email'];
                header("location: student/dashboard.php");
                exit();
            } else {
                $error = "Invalid password";
            }
        } else {
            $error = "Student not found";
        }
    }
    // Company login
    elseif($login_role == 'company') {
        $sql = "SELECT * FROM companies WHERE email = '$username'";
        $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            if(password_verify($password, $row['password'])) {
                $_SESSION['company_id'] = $row['company_id'];
                $_SESSION['company_name'] = $row['company_name'];
                $_SESSION['company_email'] = $row['email'];
                header("location: company/dashboard.php");
                exit();
            } else {
                $error = "Invalid password";
            }
        } else {
            $error = "Company not found";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Placement Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <h2>Placement Portal</h2>
                <p>Login to your account</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Role Selection -->
            <div class="role-selector">
                <div class="role-btn <?php echo $role == 'admin' ? 'active' : ''; ?>" onclick="selectRole('admin')">
                    <div>Admin</div>
                </div>
                <div class="role-btn <?php echo $role == 'student' ? 'active' : ''; ?>" onclick="selectRole('student')">
                    <div>Student</div>
                </div>
                <div class="role-btn <?php echo $role == 'company' ? 'active' : ''; ?>" onclick="selectRole('company')">
                    <div>Company</div>
                </div>
            </div>

            <!-- Login Form -->
            <form method="POST" action="">
                <input type="hidden" name="role" id="selectedRole" value="<?php echo $role; ?>">
                
                <div class="form-group">
                    <label class="form-label">
                        <?php 
                        if($role == 'admin') echo 'Username';
                        elseif($role == 'student') echo 'Email or Roll Number';
                        else echo 'Email';
                        ?>
                    </label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            </form>

            <div style="text-align: center; margin-top: 1.5rem;">
                <?php if($role == 'student'): ?>
                    <p>Don't have an account? <a href="student/register.php" style="color: #000000; font-weight: bold;">Register here</a></p>
                <?php elseif($role == 'company'): ?>
                    <p>Don't have an account? <a href="company/register.php" style="color: #000000; font-weight: bold;">Register here</a></p>
                <?php endif; ?>
            </div>

            <div style="text-align: center; margin-top: 1rem;">
                <a href="index.php" style="color: #666666; text-decoration: none;">Back to Home</a>
            </div>
        </div>
    </div>

    <script>
        function selectRole(role) {
            window.location.href = 'login.php?role=' + role;
        }
    </script>
    <script src="assets/js/script.js"></script>
</body>
</html>
