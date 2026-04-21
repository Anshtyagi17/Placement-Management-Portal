<?php
session_start();
require_once '../config.php';
is_logged_in('student');

$student_id = $_SESSION['student_id'];

// Get student details
$sql = "SELECT * FROM students WHERE student_id = $student_id";
$result = mysqli_query($conn, $sql);
$student = mysqli_fetch_assoc($result);

// Count statistics
$total_applications = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as count FROM applications WHERE student_id = $student_id"))['count'];

$selected_count = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as count FROM applications WHERE student_id = $student_id AND status = 'Selected'"))['count'];

$pending_count = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as count FROM applications WHERE student_id = $student_id AND status = 'Pending'"))['count'];

// Get recent notifications
$notifications = mysqli_query($conn, "SELECT * FROM notifications ORDER BY date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Placement Portal</title>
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
            <h1>Welcome, <?php echo $student['name']; ?>!</h1>
            <p style="color: #666666; margin-bottom: 2rem;">
                Roll No: <?php echo $student['roll_no']; ?> | Department: <?php echo $student['department']; ?>
            </p>

            <!-- Statistics Cards -->
            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_applications; ?></div>
                    <div class="stat-label">Total Applications</div>
                </div>
                <div class="stat-card" style="background: #333333; border: 2px solid #ffffff;">
                    <div class="stat-number"><?php echo $selected_count; ?></div>
                    <div class="stat-label">Selected</div>
                </div>
                <div class="stat-card" style="background: #4a4a4a; border: 2px solid #ffffff;">
                    <div class="stat-number"><?php echo $pending_count; ?></div>
                    <div class="stat-label">Pending</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    <a href="profile.php" class="btn btn-primary">Update Profile</a>
                    <a href="view_drives.php" class="btn btn-success">Browse Jobs</a>
                    <a href="applications.php" class="btn btn-warning">View Applications</a>
                </div>
            </div>

            <!-- Recent Notifications -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Notifications</h3>
                </div>
                <?php if(mysqli_num_rows($notifications) > 0): ?>
                    <?php while($notification = mysqli_fetch_assoc($notifications)): ?>
                        <div class="alert alert-info" style="margin-bottom: 0.5rem;">
                            <strong><?php echo date('M d, Y', strtotime($notification['date'])); ?>:</strong>
                            <?php echo $notification['message']; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: #666666;">No notifications yet.</p>
                <?php endif; ?>
            </div>

            <!-- Profile Overview -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Profile Overview</h3>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <p><strong>Email:</strong> <?php echo $student['email']; ?></p>
                        <p><strong>Phone:</strong> <?php echo $student['phone']; ?></p>
                        <p><strong>CGPA:</strong> <?php echo $student['cgpa']; ?></p>
                    </div>
                    <div>
                        <p><strong>Skills:</strong> <?php echo $student['skills']; ?></p>
                        <p><strong>Resume:</strong> 
                            <?php if($student['resume']): ?>
                                <a href="../uploads/<?php echo $student['resume']; ?>" target="_blank" class="btn btn-sm btn-primary">View Resume</a>
                            <?php else: ?>
                                <span class="badge badge-warning">Not Uploaded</span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
