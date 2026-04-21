<?php
session_start();
require_once '../config.php';
is_logged_in('student');

$student_id = $_SESSION['student_id'];
$success = '';
$error = '';

// Handle profile update
if($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST['update_profile'])) {
        $name = clean_input($_POST['name']);
        $phone = clean_input($_POST['phone']);
        $cgpa = clean_input($_POST['cgpa']);
        $skills = clean_input($_POST['skills']);
        
        $sql = "UPDATE students SET name='$name', phone='$phone', cgpa='$cgpa', skills='$skills' 
                WHERE student_id = $student_id";
        
        if(mysqli_query($conn, $sql)) {
            $success = "Profile updated successfully!";
            $_SESSION['student_name'] = $name;
        } else {
            $error = "Error updating profile: " . mysqli_error($conn);
        }
    }
    
    // Handle resume upload
    if(isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
        $allowed = ['pdf'];
        $filename = $_FILES['resume']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        $filesize = $_FILES['resume']['size'];
        
        if(in_array(strtolower($filetype), $allowed) && $filesize < 5000000) {
            $new_filename = $student_id . '_' . time() . '.pdf';
            $upload_path = '../uploads/' . $new_filename;
            
            if(move_uploaded_file($_FILES['resume']['tmp_name'], $upload_path)) {
                $sql = "UPDATE students SET resume='$new_filename' WHERE student_id = $student_id";
                if(mysqli_query($conn, $sql)) {
                    $success = "Resume uploaded successfully!";
                }
            } else {
                $error = "Error uploading file.";
            }
        } else {
            $error = "Invalid file type or size. Only PDF files under 5MB are allowed.";
        }
    }
}

// Get student details
$sql = "SELECT * FROM students WHERE student_id = $student_id";
$result = mysqli_query($conn, $sql);
$student = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Placement Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="navbar-brand">
                Placement Portal
            </a>
            <ul class="navbar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="view_drives.php">Job Drives</a></li>
                <li><a href="applications.php">My Applications</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="main-content" style="margin-left: 0;">
        <div class="container">
            <h1>My Profile</h1>

            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
                <!-- Update Profile Form -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Update Profile Information</h3>
                    </div>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" 
                                   value="<?php echo $student['name']; ?>" required>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label class="form-label">Roll Number</label>
                                <input type="text" class="form-control" 
                                       value="<?php echo $student['roll_no']; ?>" disabled>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Department</label>
                                <input type="text" class="form-control" 
                                       value="<?php echo $student['department']; ?>" disabled>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" 
                                       value="<?php echo $student['email']; ?>" disabled>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" 
                                       value="<?php echo $student['phone']; ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">CGPA (out of 10)</label>
                            <input type="number" name="cgpa" class="form-control" 
                                   step="0.01" min="0" max="10"
                                   value="<?php echo $student['cgpa']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Skills (comma separated)</label>
                            <textarea name="skills" class="form-control" required><?php echo $student['skills']; ?></textarea>
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>

                <!-- Resume Upload -->
                <div>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Resume</h3>
                        </div>
                        <?php if($student['resume']): ?>
                            <div style="text-align: center; padding: 1rem;">
                                <p class="badge badge-success">Resume Uploaded</p>
                                <p style="margin: 1rem 0;">
                                    <a href="../uploads/<?php echo $student['resume']; ?>" 
                                       target="_blank" class="btn btn-primary">View Resume</a>
                                </p>
                            </div>
                        <?php else: ?>
                            <p style="color: #f59e0b; text-align: center;">No resume uploaded yet</p>
                        <?php endif; ?>
                        
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="form-group">
                                <label class="form-label">Upload New Resume (PDF only)</label>
                                <input type="file" name="resume" class="form-control" 
                                       accept=".pdf" onchange="validateFileUpload(this)" required>
                                <small style="color: #666666;">Maximum file size: 5MB</small>
                            </div>
                            <button type="submit" class="btn btn-success" style="width: 100%;">Upload Resume</button>
                        </form>
                    </div>

                    <!-- Account Info -->
                    <div class="card" style="margin-top: 1rem;">
                        <div class="card-header">
                            <h3 class="card-title">Account Information</h3>
                        </div>
                        <p><strong>Student ID:</strong> <?php echo $student['student_id']; ?></p>
                        <p><strong>Registered On:</strong> 
                            <?php echo date('M d, Y', strtotime($student['created_at'])); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
