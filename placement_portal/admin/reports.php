<?php
session_start();
require_once '../config.php';
is_logged_in('admin');

// Get comprehensive statistics
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students"))['count'];
$total_companies = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM companies"))['count'];
$total_applications = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM applications"))['count'];
$selected_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT student_id) as count FROM applications WHERE status = 'Selected'"))['count'];
$pending_applications = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM applications WHERE status = 'Pending'"))['count'];
$rejected_applications = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM applications WHERE status = 'Rejected'"))['count'];

// Department-wise placement statistics
$dept_stats = mysqli_query($conn, 
    "SELECT s.department, 
            COUNT(DISTINCT s.student_id) as total_students,
            COUNT(DISTINCT CASE WHEN a.status = 'Selected' THEN s.student_id END) as placed_students
     FROM students s
     LEFT JOIN applications a ON s.student_id = a.student_id
     GROUP BY s.department
     ORDER BY s.department");

// Company-wise selections
$company_stats = mysqli_query($conn,
    "SELECT c.company_name, c.job_role, c.package,
            COUNT(a.application_id) as total_applications,
            SUM(CASE WHEN a.status = 'Selected' THEN 1 ELSE 0 END) as selected,
            SUM(CASE WHEN a.status = 'Pending' THEN 1 ELSE 0 END) as pending
     FROM companies c
     LEFT JOIN applications a ON c.company_id = a.company_id
     GROUP BY c.company_id
     ORDER BY selected DESC");

// Top performing students
$top_students = mysqli_query($conn,
    "SELECT s.name, s.roll_no, s.department, s.cgpa,
            COUNT(CASE WHEN a.status = 'Selected' THEN 1 END) as selections
     FROM students s
     LEFT JOIN applications a ON s.student_id = a.student_id
     WHERE a.status = 'Selected'
     GROUP BY s.student_id
     ORDER BY selections DESC, s.cgpa DESC
     LIMIT 10");

// Recent placements
$recent_placements = mysqli_query($conn,
    "SELECT s.name, s.roll_no, c.company_name, c.job_role, c.package, a.applied_date
     FROM applications a
     JOIN students s ON a.student_id = s.student_id
     JOIN companies c ON a.company_id = c.company_id
     WHERE a.status = 'Selected'
     ORDER BY a.applied_date DESC
     LIMIT 10");

$placement_rate = $total_students > 0 ? round(($selected_students / $total_students) * 100, 2) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Placement Reports - Placement Portal</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        @media print {
            .navbar, .no-print { display: none; }
            body { background: white; }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar no-print">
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
            <div class="flex-between no-print">
                <h1>Placement Reports</h1>
                <button onclick="printPage()" class="btn btn-primary">Print Report</button>
            </div>

            <!-- Overall Statistics -->
            <div class="dashboard-grid" style="margin-top: 2rem;">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_students; ?></div>
                    <div class="stat-label">Total Students</div>
                </div>
                <div class="stat-card" style="background: #333333; border: 2px solid #ffffff;">
                    <div class="stat-number"><?php echo $selected_students; ?></div>
                    <div class="stat-label">Students Placed</div>
                </div>
                <div class="stat-card" style="background: #666666; border: 2px solid #ffffff;">
                    <div class="stat-number"><?php echo $placement_rate; ?>%</div>
                    <div class="stat-label">Placement Rate</div>
                </div>
                <div class="stat-card" style="background: #4a4a4a; border: 2px solid #ffffff;">
                    <div class="stat-number"><?php echo $total_companies; ?></div>
                    <div class="stat-label">Recruiting Companies</div>
                </div>
            </div>

            <!-- Department-wise Statistics -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Department-wise Placement Statistics</h3>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th>Total Students</th>
                                <th>Students Placed</th>
                                <th>Placement Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($dept = mysqli_fetch_assoc($dept_stats)): ?>
                                <?php $dept_rate = $dept['total_students'] > 0 ? round(($dept['placed_students'] / $dept['total_students']) * 100, 2) : 0; ?>
                                <tr>
                                    <td><strong><?php echo $dept['department']; ?></strong></td>
                                    <td><?php echo $dept['total_students']; ?></td>
                                    <td><?php echo $dept['placed_students']; ?></td>
                                    <td><span class="badge badge-success"><?php echo $dept_rate; ?>%</span></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Company-wise Statistics -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Company-wise Recruitment Statistics</h3>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Job Role</th>
                                <th>Package</th>
                                <th>Applications</th>
                                <th>Selected</th>
                                <th>Pending</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($comp = mysqli_fetch_assoc($company_stats)): ?>
                                <tr>
                                    <td><strong><?php echo $comp['company_name']; ?></strong></td>
                                    <td><?php echo $comp['job_role']; ?></td>
                                    <td><?php echo $comp['package']; ?></td>
                                    <td><?php echo $comp['total_applications']; ?></td>
                                    <td><span class="badge badge-success"><?php echo $comp['selected']; ?></span></td>
                                    <td><span class="badge badge-warning"><?php echo $comp['pending']; ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Top Performing Students -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Top Performing Students (Multiple Offers)</h3>
                </div>
                <?php if(mysqli_num_rows($top_students) > 0): ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Roll No</th>
                                    <th>Department</th>
                                    <th>CGPA</th>
                                    <th>Offers Received</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($student = mysqli_fetch_assoc($top_students)): ?>
                                    <tr>
                                        <td><strong><?php echo $student['name']; ?></strong></td>
                                        <td><?php echo $student['roll_no']; ?></td>
                                        <td><?php echo $student['department']; ?></td>
                                        <td><span class="badge badge-success"><?php echo $student['cgpa']; ?></span></td>
                                        <td><span class="badge badge-primary"><?php echo $student['selections']; ?></span></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="color: #666666; text-align: center; padding: 2rem;">No placements yet.</p>
                <?php endif; ?>
            </div>

            <!-- Recent Placements -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Placements</h3>
                </div>
                <?php if(mysqli_num_rows($recent_placements) > 0): ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Roll No</th>
                                    <th>Company</th>
                                    <th>Job Role</th>
                                    <th>Package</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($placement = mysqli_fetch_assoc($recent_placements)): ?>
                                    <tr>
                                        <td><strong><?php echo $placement['name']; ?></strong></td>
                                        <td><?php echo $placement['roll_no']; ?></td>
                                        <td><?php echo $placement['company_name']; ?></td>
                                        <td><?php echo $placement['job_role']; ?></td>
                                        <td><?php echo $placement['package']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($placement['applied_date'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="color: #666666; text-align: center; padding: 2rem;">No placements yet.</p>
                <?php endif; ?>
            </div>

            <!-- Summary -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Summary</h3>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div>
                        <h4>Application Statistics</h4>
                        <p><strong>Total Applications:</strong> <?php echo $total_applications; ?></p>
                        <p><strong>Pending Review:</strong> <span class="badge badge-warning"><?php echo $pending_applications; ?></span></p>
                        <p><strong>Selected:</strong> <span class="badge badge-success"><?php echo $total_applications - $pending_applications - $rejected_applications; ?></span></p>
                        <p><strong>Rejected:</strong> <span class="badge badge-danger"><?php echo $rejected_applications; ?></span></p>
                    </div>
                    <div>
                        <h4>Placement Status</h4>
                        <p><strong>Students Registered:</strong> <?php echo $total_students; ?></p>
                        <p><strong>Students Placed:</strong> <span class="badge badge-success"><?php echo $selected_students; ?></span></p>
                        <p><strong>Students Unplaced:</strong> <span class="badge badge-warning"><?php echo $total_students - $selected_students; ?></span></p>
                        <p><strong>Overall Success Rate:</strong> <span class="badge badge-primary"><?php echo $placement_rate; ?>%</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
