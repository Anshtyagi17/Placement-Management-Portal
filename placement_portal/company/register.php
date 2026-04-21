<?php
session_start();
require_once '../config.php';

$success = '';
$error = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $company_name = clean_input($_POST['company_name']);
    $email = clean_input($_POST['email']);
    $job_role = clean_input($_POST['job_role']);
    $min_cgpa = clean_input($_POST['min_cgpa']);
    $skills_required = clean_input($_POST['skills_required']);
    $package = clean_input($_POST['package']);
    $drive_date = clean_input($_POST['drive_date']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Check if email already exists
    $check_sql = "SELECT * FROM companies WHERE email = '$email'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if(mysqli_num_rows($check_result) > 0) {
        $error = "Email already registered!";
    } else {
        $sql = "INSERT INTO companies (company_name, email, job_role, min_cgpa, skills_required, package, drive_date, password) 
                VALUES ('$company_name', '$email', '$job_role', '$min_cgpa', '$skills_required', '$package', '$drive_date', '$password')";
        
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
    <title>Company Registration - Placement Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box" style="max-width: 600px;">
            <div class="login-header">
                <h2>Company Registration</h2>
                <p>Register for campus recruitment</p>
            </div>

            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="" onsubmit="return validateCompanyForm()">
                <div class="form-group">
                    <label class="form-label">Company Name</label>
                    <input type="text" id="company_name" name="company_name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Company Email</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Job Role</label>
                        <input type="text" id="job_role" name="job_role" class="form-control" 
                               placeholder="e.g., Software Developer" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Minimum CGPA</label>
                        <input type="number" id="min_cgpa" name="min_cgpa" class="form-control" 
                               step="0.01" min="0" max="10" required
                               onchange="validateCGPAInput(this)">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Required Skills (comma separated)</label>
                    <textarea id="skills_required" name="skills_required" class="form-control" 
                              placeholder="e.g., Java, Python, MySQL" required></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Package Offered</label>
                        <input type="text" id="package" name="package" class="form-control" 
                               placeholder="e.g., 6-8 LPA" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Drive Date</label>
                        <input type="date" id="drive_date" name="drive_date" class="form-control" required>
                    </div>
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

                <button type="submit" class="btn btn-warning" style="width: 100%;">Register Company</button>
            </form>

            <div style="text-align: center; margin-top: 1.5rem;">
                <p>Already registered? <a href="../login.php?role=company" style="color: #000000; font-weight: bold;">Login here</a></p>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
