<?php
session_start();
require_once '../config.php';
is_logged_in('company');

$company_id = $_SESSION['company_id'];
$success = '';
$error = '';

// Handle status update
if(isset($_POST['update_status'])) {
    $application_id = clean_input($_POST['application_id']);
    $new_status = clean_input($_POST['status']);
    
    $sql = "UPDATE applications SET status = '$new_status' WHERE application_id = $application_id";
    if(mysqli_query($conn, $sql)) {
        $success = "Application status updated successfully!";
    } else {
        $error = "Error updating status: " . mysqli_error($conn);
    }
}

// Get all applications for this company
$sql = "SELECT a.*, s.name, s.roll_no, s.department, s.email, s.phone, s.cgpa, s.skills, s.resume
        FROM applications a
        INNER JOIN students s ON a.student_id = s.student_id
        WHERE a.company_id = $company_id
        ORDER BY a.applied_date DESC";
$applications = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Applications - Placement Portal</title>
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
            <h1>Review Applications</h1>
            <p style="color: #666666; margin-bottom: 2rem;">
                Manage student applications for your recruitment drive
            </p>

            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if(mysqli_num_rows($applications) > 0): ?>
                <!-- Filter Buttons -->
                <div class="card" style="margin-bottom: 1rem;">
                    <div style="display: flex; gap: 1rem;">
                        <button class="btn btn-secondary btn-sm" onclick="filterApplications('all')">All</button>
                        <button class="btn btn-warning btn-sm" onclick="filterApplications('Pending')">Pending</button>
                        <button class="btn btn-success btn-sm" onclick="filterApplications('Selected')">Selected</button>
                        <button class="btn btn-danger btn-sm" onclick="filterApplications('Rejected')">Rejected</button>
                    </div>
                </div>

                <!-- Applications List -->
                <div style="display: grid; gap: 1.5rem;" id="applicationsList">
                    <?php while($app = mysqli_fetch_assoc($applications)): ?>
                        <div class="card application-card" data-status="<?php echo $app['status']; ?>">
                            <div class="flex-between">
                                <div>
                                    <h3 style="color: #000000; margin-bottom: 0.5rem;">
                                        <?php echo $app['name']; ?>
                                    </h3>
                                    <p style="color: #666666;">
                                        <?php echo $app['roll_no']; ?> | <?php echo $app['department']; ?>
                                    </p>
                                </div>
                                <div>
                                    <?php
                                    $badge = $app['status'] == 'Selected' ? 'badge-success' : 
                                            ($app['status'] == 'Rejected' ? 'badge-danger' : 'badge-warning');
                                    ?>
                                    <span class="badge <?php echo $badge; ?>" style="font-size: 1rem; padding: 0.5rem 1rem;">
                                        <?php echo $app['status']; ?>
                                    </span>
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem; padding: 1rem; background: #f8fafc; border-radius: 8px;">
                                <div>
                                    <p><strong>Email:</strong><br><?php echo $app['email']; ?></p>
                                </div>
                                <div>
                                    <p><strong>Phone:</strong><br><?php echo $app['phone']; ?></p>
                                </div>
                                <div>
                                    <p><strong>CGPA:</strong><br>
                                        <span class="badge badge-success"><?php echo $app['cgpa']; ?></span>
                                    </p>
                                </div>
                                <div>
                                    <p><strong>Applied:</strong><br><?php echo date('M d, Y', strtotime($app['applied_date'])); ?></p>
                                </div>
                            </div>

                            <div style="margin-top: 1rem;">
                                <p><strong>Skills:</strong> <?php echo $app['skills']; ?></p>
                            </div>

                            <div style="margin-top: 1rem; display: flex; gap: 1rem; align-items: center;">
                                <?php if($app['resume']): ?>
                                    <a href="../uploads/<?php echo $app['resume']; ?>" 
                                       target="_blank" class="btn btn-primary">View Resume</a>
                                <?php endif; ?>

                                <form method="POST" action="" style="display: flex; gap: 1rem; margin-left: auto;">
                                    <input type="hidden" name="application_id" value="<?php echo $app['application_id']; ?>">
                                    <select name="status" class="form-control" style="width: auto;">
                                        <option value="Pending" <?php echo $app['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Selected" <?php echo $app['status'] == 'Selected' ? 'selected' : ''; ?>>Selected</option>
                                        <option value="Rejected" <?php echo $app['status'] == 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-success">Update Status</button>
                                </form>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

            <?php else: ?>
                <div class="card" style="text-align: center; padding: 3rem;">
                    <h3 style="color: #666666;">No Applications Received</h3>
                    <p style="color: #999999;">You haven't received any applications yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
    <script>
        function filterApplications(status) {
            const cards = document.querySelectorAll('.application-card');
            cards.forEach(card => {
                if (status === 'all' || card.dataset.status === status) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
