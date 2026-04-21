<?php
session_start();
require_once '../config.php';
is_logged_in('admin');

// Get statistics
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students"))['count'];
$total_companies = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM companies"))['count'];
$total_applications = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM applications"))['count'];
$selected_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT student_id) as count FROM applications WHERE status = 'Selected'"))['count'];

// Get recent activities
$recent_students = mysqli_query($conn, "SELECT * FROM students ORDER BY created_at DESC LIMIT 5");
$recent_companies = mysqli_query($conn, "SELECT * FROM companies ORDER BY created_at DESC LIMIT 5");
$recent_applications = mysqli_query($conn, 
    "SELECT a.*, s.name as student_name, c.company_name 
     FROM applications a 
     JOIN students s ON a.student_id = s.student_id 
     JOIN companies c ON a.company_id = c.company_id 
     ORDER BY a.applied_date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Placement Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="navbar-brand">
                Placement Portal - Admin
            </a>
            <ul class="navbar-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="manage_students.php">Students</a></li>
                <li><a href="manage_companies.php">Companies</a></li>
                <li><a href="notifications.php">Notifications</a></li>
                <li><a href="reports.php">Reports</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="main-content" style="margin-left: 0;">
        <div class="container">
            <h1>Admin Dashboard</h1>
            <p style="color: #666666; margin-bottom: 2rem;">
                Welcome, <?php echo $_SESSION['admin_username']; ?>! Manage the entire placement portal.
            </p>

            <!-- Statistics Cards -->
            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_students; ?></div>
                    <div class="stat-label">Total Students</div>
                </div>
                <div class="stat-card" style="background: #4a4a4a; border: 2px solid #ffffff;">
                    <div class="stat-number"><?php echo $total_companies; ?></div>
                    <div class="stat-label">Total Companies</div>
                </div>
                <div class="stat-card" style="background: #666666; border: 2px solid #ffffff;">
                    <div class="stat-number"><?php echo $total_applications; ?></div>
                    <div class="stat-label">Total Applications</div>
                </div>
                <div class="stat-card" style="background: #333333; border: 2px solid #ffffff;">
                    <div class="stat-number"><?php echo $selected_students; ?></div>
                    <div class="stat-label">Students Placed</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    <a href="manage_students.php" class="btn btn-primary">Manage Students</a>
                    <a href="manage_companies.php" class="btn btn-warning">Manage Companies</a>
                    <a href="notifications.php" class="btn btn-success">Post Notification</a>
                    <a href="reports.php" class="btn btn-secondary">View Reports</a>
                </div>
            </div>

            <!-- Two Column Layout -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <!-- Recent Students -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Students</h3>
                    </div>
                    <?php if(mysqli_num_rows($recent_students) > 0): ?>
                        <div style="display: grid; gap: 0.5rem;">
                            <?php while($student = mysqli_fetch_assoc($recent_students)): ?>
                                <div style="padding: 0.75rem; background: #f8fafc; border-radius: 6px;">
                                    <p style="margin: 0;"><strong><?php echo $student['name']; ?></strong></p>
                                    <p style="margin: 0; color: #666666; font-size: 0.875rem;">
                                        <?php echo $student['roll_no']; ?> | CGPA: <?php echo $student['cgpa']; ?>
                                    </p>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <p style="color: #666666;">No students registered yet.</p>
                    <?php endif; ?>
                </div>

                <!-- Recent Companies -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Companies</h3>
                    </div>
                    <?php if(mysqli_num_rows($recent_companies) > 0): ?>
                        <div style="display: grid; gap: 0.5rem;">
                            <?php while($company = mysqli_fetch_assoc($recent_companies)): ?>
                                <div style="padding: 0.75rem; background: #f8fafc; border-radius: 6px;">
                                    <p style="margin: 0;"><strong><?php echo $company['company_name']; ?></strong></p>
                                    <p style="margin: 0; color: #666666; font-size: 0.875rem;">
                                        <?php echo $company['job_role']; ?> | <?php echo $company['package']; ?>
                                    </p>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <p style="color: #666666;">No companies registered yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Applications -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Applications</h3>
                </div>
                <?php if(mysqli_num_rows($recent_applications) > 0): ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Company</th>
                                    <th>Applied On</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($app = mysqli_fetch_assoc($recent_applications)): ?>
                                    <tr>
                                        <td><?php echo $app['student_name']; ?></td>
                                        <td><?php echo $app['company_name']; ?></td>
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
                <?php else: ?>
                    <p style="color: #666666; text-align: center; padding: 2rem;">No applications yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
