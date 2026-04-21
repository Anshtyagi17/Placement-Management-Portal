<?php
session_start();
require_once '../config.php';
is_logged_in('student');

$student_id = $_SESSION['student_id'];

// Get all applications with company details
$sql = "SELECT a.*, c.company_name, c.job_role, c.package, c.drive_date
        FROM applications a
        INNER JOIN companies c ON a.company_id = c.company_id
        WHERE a.student_id = $student_id
        ORDER BY a.applied_date DESC";
$applications = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - Placement Portal</title>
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
            <h1>My Applications</h1>
            <p style="color: #666666; margin-bottom: 2rem;">
                Track the status of your job applications
            </p>

            <?php if(mysqli_num_rows($applications) > 0): ?>
                <div class="table-container">
                    <table id="applicationsTable">
                        <thead>
                            <tr>
                                <th>Application ID</th>
                                <th>Company</th>
                                <th>Job Role</th>
                                <th>Package</th>
                                <th>Drive Date</th>
                                <th>Applied On</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($app = mysqli_fetch_assoc($applications)): ?>
                                <tr>
                                    <td>#<?php echo $app['application_id']; ?></td>
                                    <td><strong><?php echo $app['company_name']; ?></strong></td>
                                    <td><?php echo $app['job_role']; ?></td>
                                    <td><?php echo $app['package']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($app['drive_date'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($app['applied_date'])); ?></td>
                                    <td>
                                        <?php
                                        $status = $app['status'];
                                        $badge_class = '';
                                        if($status == 'Selected') {
                                            $badge_class = 'badge-success';
                                        } elseif($status == 'Rejected') {
                                            $badge_class = 'badge-danger';
                                        } else {
                                            $badge_class = 'badge-warning';
                                        }
                                        ?>
                                        <span class="badge <?php echo $badge_class; ?>">
                                            <?php echo $status; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Summary Stats -->
                <div class="dashboard-grid" style="margin-top: 2rem;">
                    <?php
                    mysqli_data_seek($applications, 0);
                    $total = 0;
                    $selected = 0;
                    $rejected = 0;
                    $pending = 0;
                    
                    while($app = mysqli_fetch_assoc($applications)) {
                        $total++;
                        if($app['status'] == 'Selected') $selected++;
                        elseif($app['status'] == 'Rejected') $rejected++;
                        else $pending++;
                    }
                    ?>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $total; ?></div>
                        <div class="stat-label">Total Applications</div>
                    </div>
                    <div class="stat-card" style="background: #333333; border: 2px solid #ffffff;">
                        <div class="stat-number"><?php echo $selected; ?></div>
                        <div class="stat-label">Selected</div>
                    </div>
                    <div class="stat-card" style="background: #1a1a1a; border: 2px solid #ffffff;">
                        <div class="stat-number"><?php echo $rejected; ?></div>
                        <div class="stat-label">Rejected</div>
                    </div>
                    <div class="stat-card" style="background: #4a4a4a; border: 2px solid #ffffff;">
                        <div class="stat-number"><?php echo $pending; ?></div>
                        <div class="stat-label">Pending</div>
                    </div>
                </div>

                <?php if($selected > 0): ?>
                    <div class="alert alert-success" style="margin-top: 2rem;">
                        Congratulations! You have been selected by <?php echo $selected; ?> compan<?php echo $selected > 1 ? 'ies' : 'y'; ?>!
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="card" style="text-align: center; padding: 3rem;">
                    <h3 style="color: #666666;">No Applications Yet</h3>
                    <p style="color: #999999; margin: 1rem 0;">You haven't applied to any job drives yet.</p>
                    <a href="view_drives.php" class="btn btn-primary">Browse Job Drives</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
