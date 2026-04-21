<?php
session_start();
require_once '../config.php';
is_logged_in('student');

$student_id = $_SESSION['student_id'];
$success = '';
$error = '';

// Handle application submission
if(isset($_POST['apply'])) {
    $company_id = clean_input($_POST['company_id']);
    
    // Check if already applied
    $check_sql = "SELECT * FROM applications WHERE student_id = $student_id AND company_id = $company_id";
    $check_result = mysqli_query($conn, $check_sql);
    
    if(mysqli_num_rows($check_result) > 0) {
        $error = "You have already applied to this company!";
    } else {
        $sql = "INSERT INTO applications (student_id, company_id, status) VALUES ($student_id, $company_id, 'Pending')";
        if(mysqli_query($conn, $sql)) {
            $success = "Application submitted successfully!";
        } else {
            $error = "Error submitting application: " . mysqli_error($conn);
        }
    }
}

// Get student's CGPA and skills
$student_sql = "SELECT cgpa, skills FROM students WHERE student_id = $student_id";
$student_result = mysqli_query($conn, $student_sql);
$student_data = mysqli_fetch_assoc($student_result);
$student_cgpa = $student_data['cgpa'];

// Get all active job drives
$sql = "SELECT c.*, 
        (SELECT COUNT(*) FROM applications WHERE company_id = c.company_id AND student_id = $student_id) as applied
        FROM companies c 
        WHERE c.status = 'active' AND c.drive_date >= CURDATE()
        ORDER BY c.drive_date ASC";
$companies = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Drives - Placement Portal</title>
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
            <h1>Available Job Drives</h1>
            <p style="color: #666666; margin-bottom: 2rem;">
                Browse and apply to placement drives. Your CGPA: <strong><?php echo $student_cgpa; ?></strong>
            </p>

            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <div style="display: grid; gap: 1.5rem;">
                <?php if(mysqli_num_rows($companies) > 0): ?>
                    <?php while($company = mysqli_fetch_assoc($companies)): ?>
                        <?php
                        $is_eligible = $student_cgpa >= $company['min_cgpa'];
                        $has_applied = $company['applied'] > 0;
                        ?>
                        <div class="card">
                            <div class="flex-between">
                                <div>
                                    <h3 style="color: #000000; margin-bottom: 0.5rem;">
                                        <?php echo $company['company_name']; ?>
                                    </h3>
                                    <p style="color: #666666; font-size: 1.1rem; margin-bottom: 1rem;">
                                        <strong><?php echo $company['job_role']; ?></strong>
                                    </p>
                                </div>
                                <div style="text-align: right;">
                                    <?php if($has_applied): ?>
                                        <span class="badge badge-primary" style="font-size: 1rem; padding: 0.5rem 1rem;">Already Applied</span>
                                    <?php elseif(!$is_eligible): ?>
                                        <span class="badge badge-danger" style="font-size: 1rem; padding: 0.5rem 1rem;">Not Eligible</span>
                                    <?php else: ?>
                                        <span class="badge badge-success" style="font-size: 1rem; padding: 0.5rem 1rem;">Eligible</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem; padding: 1rem; background: #f8fafc; border-radius: 8px;">
                                <div>
                                    <p><strong>Email:</strong><br><?php echo $company['email']; ?></p>
                                </div>
                                <div>
                                    <p><strong>Min CGPA:</strong><br><?php echo $company['min_cgpa']; ?></p>
                                </div>
                                <div>
                                    <p><strong>Package:</strong><br><?php echo $company['package']; ?></p>
                                </div>
                                <div>
                                    <p><strong>Drive Date:</strong><br><?php echo date('M d, Y', strtotime($company['drive_date'])); ?></p>
                                </div>
                            </div>

                            <div style="margin-top: 1rem;">
                                <p><strong>Required Skills:</strong> <?php echo $company['skills_required']; ?></p>
                            </div>

                            <?php if(!$has_applied && $is_eligible): ?>
                                <form method="POST" action="" style="margin-top: 1rem;" 
                                      onsubmit="return confirmApplication('<?php echo $company['company_name']; ?>')">
                                    <input type="hidden" name="company_id" value="<?php echo $company['company_id']; ?>">
                                    <button type="submit" name="apply" class="btn btn-primary">Apply Now</button>
                                </form>
                            <?php elseif(!$is_eligible): ?>
                                <p style="color: #ef4444; margin-top: 1rem;">
                                    You need a minimum CGPA of <?php echo $company['min_cgpa']; ?> to apply for this position.
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="card" style="text-align: center; padding: 3rem;">
                        <h3 style="color: #666666;">No Active Job Drives Available</h3>
                        <p style="color: #999999;">Check back later for new opportunities!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
