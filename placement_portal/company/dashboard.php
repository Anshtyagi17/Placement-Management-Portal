<?php
session_start();
require_once '../config.php';
is_logged_in('company');

$company_id = $_SESSION['company_id'];

// Get company details
$sql = "SELECT * FROM companies WHERE company_id = $company_id";
$result = mysqli_query($conn, $sql);
$company = mysqli_fetch_assoc($result);

// Count statistics
$total_applications = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as count FROM applications WHERE company_id = $company_id"))['count'];

$pending_count = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as count FROM applications WHERE company_id = $company_id AND status = 'Pending'"))['count'];

$selected_count = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as count FROM applications WHERE company_id = $company_id AND status = 'Selected'"))['count'];

// Get eligible students count
$eligible_students = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as count FROM students WHERE cgpa >= {$company['min_cgpa']}"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Dashboard - Placement Portal</title>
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
                <li><a href="view_students.php">Eligible Students</a></li>
                <li><a href="applications.php">Applications</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="main-content" style="margin-left: 0;">
        <div class="container">
            <h1>Welcome, <?php echo $company['company_name']; ?>!</h1>
            <p style="color: #666666; margin-bottom: 2rem;">
                Manage your recruitment drive
            </p>

            <!-- Statistics Cards -->
            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_applications; ?></div>
                    <div class="stat-label">Total Applications</div>
                </div>
                <div class="stat-card" style="background: #4a4a4a; border: 2px solid #ffffff;">
                    <div class="stat-number"><?php echo $pending_count; ?></div>
                    <div class="stat-label">Pending Review</div>
                </div>
                <div class="stat-card" style="background: #333333; border: 2px solid #ffffff;">
                    <div class="stat-number"><?php echo $selected_count; ?></div>
                    <div class="stat-label">Selected</div>
                </div>
                <div class="stat-card" style="background: #666666; border: 2px solid #ffffff;">
                    <div class="stat-number"><?php echo $eligible_students; ?></div>
                    <div class="stat-label">Eligible Students</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    <a href="view_students.php" class="btn btn-primary">View Eligible Students</a>
                    <a href="applications.php" class="btn btn-success">Review Applications</a>
                </div>
            </div>

            <!-- Job Posting Details -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Your Job Posting</h3>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div>
                        <p><strong>Email:</strong> <?php echo $company['email']; ?></p>
                        <p><strong>Job Role:</strong> <?php echo $company['job_role']; ?></p>
                        <p><strong>Min CGPA:</strong> <?php echo $company['min_cgpa']; ?></p>
                        <p><strong>Package:</strong> <?php echo $company['package']; ?></p>
                    </div>
                    <div>
                        <p><strong>Drive Date:</strong> <?php echo date('M d, Y', strtotime($company['drive_date'])); ?></p>
                        <p><strong>Skills Required:</strong> <?php echo $company['skills_required']; ?></p>
                        <p><strong>Status:</strong> 
                            <span class="badge badge-success"><?php echo ucfirst($company['status']); ?></span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Recent Applications -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Applications</h3>
                </div>
                <?php
                $recent_sql = "SELECT a.*, s.name, s.roll_no, s.cgpa, s.email
                               FROM applications a
                               INNER JOIN students s ON a.student_id = s.student_id
                               WHERE a.company_id = $company_id
                               ORDER BY a.applied_date DESC
                               LIMIT 5";
                $recent_apps = mysqli_query($conn, $recent_sql);
                ?>

                <?php if(mysqli_num_rows($recent_apps) > 0): ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Roll No</th>
                                    <th>CGPA</th>
                                    <th>Applied On</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($app = mysqli_fetch_assoc($recent_apps)): ?>
                                    <tr>
                                        <td><?php echo $app['name']; ?></td>
                                        <td><?php echo $app['roll_no']; ?></td>
                                        <td><?php echo $app['cgpa']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($app['applied_date'])); ?></td>
                                        <td>
                                            <?php
                                            $badge = $app['status'] == 'Selected' ? 'badge-success' : 
                                                    ($app['status'] == 'Rejected' ? 'badge-danger' : 'badge-warning');
                                            ?>
                                            <span class="badge <?php echo $badge; ?>"><?php echo $app['status']; ?></span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <div style="text-align: center; margin-top: 1rem;">
                        <a href="applications.php" class="btn btn-primary">View All Applications</a>
                    </div>
                <?php else: ?>
                    <p style="color: #666666; text-align: center; padding: 2rem;">No applications received yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
