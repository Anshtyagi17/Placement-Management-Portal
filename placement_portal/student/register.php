<?php
session_start();
require_once '../config.php';

$success = '';
$error = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = clean_input($_POST['name']);
    $roll_no = clean_input($_POST['roll_no']);
    $department = clean_input($_POST['department']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $cgpa = clean_input($_POST['cgpa']);
    $skills = clean_input($_POST['skills']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Check if email or roll number already exists
    $check_sql = "SELECT * FROM students WHERE email = '$email' OR roll_no = '$roll_no'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if(mysqli_num_rows($check_result) > 0) {
        $error = "Email or Roll Number already registered!";
    } else {
        $sql = "INSERT INTO students (name, roll_no, department, email, phone, cgpa, skills, password) 
                VALUES ('$name', '$roll_no', '$department', '$email', '$phone', '$cgpa', '$skills', '$password')";
        
        if(mysqli_query($conn, $sql)) {
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - Placement Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box" style="max-width: 600px;">
            <div class="login-header">
                <h2>Student Registration</h2>
                <p>Create your account</p>
            </div>

            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="" onsubmit="return validateStudentForm()">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Roll Number</label>
                        <input type="text" id="roll_no" name="roll_no" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Department</label>
                        <select id="department" name="department" class="form-control" required>
                            <option value="">Select Department</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Electronics">Electronics</option>
                            <option value="Mechanical">Mechanical</option>
                            <option value="Civil">Civil</option>
                            <option value="Electrical">Electrical</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" id="phone" name="phone" class="form-control" maxlength="10" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">CGPA (out of 10)</label>
                    <input type="number" id="cgpa" name="cgpa" class="form-control" 
                           step="0.01" min="0" max="10" required 
                           onchange="validateCGPAInput(this)">
                </div>

                <div class="form-group">
                    <label class="form-label">Skills (comma separated)</label>
                    <textarea id="skills" name="skills" class="form-control" 
                              placeholder="e.g., Java, Python, Web Development" required></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success" style="width: 100%;">Register</button>
            </form>

            <div style="text-align: center; margin-top: 1.5rem;">
                <p>Already have an account? <a href="../login.php?role=student" style="color: #000000; font-weight: bold;">Login here</a></p>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
