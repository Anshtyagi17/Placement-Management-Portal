<?php
session_start();
require_once '../config.php';
is_logged_in('admin');

$success = '';
$error = '';

// Handle post notification
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['post_notification'])) {
    $message = clean_input($_POST['message']);
    
    $sql = "INSERT INTO notifications (message) VALUES ('$message')";
    if(mysqli_query($conn, $sql)) {
        $success = "Notification posted successfully!";
    } else {
        $error = "Error posting notification: " . mysqli_error($conn);
    }
}

// Handle delete notification
if(isset($_GET['delete'])) {
    $id = clean_input($_GET['delete']);
    $sql = "DELETE FROM notifications WHERE notification_id = $id";
    if(mysqli_query($conn, $sql)) {
        $success = "Notification deleted successfully!";
    } else {
        $error = "Error deleting notification: " . mysqli_error($conn);
    }
}

// Get all notifications
$notifications = mysqli_query($conn, "SELECT * FROM notifications ORDER BY date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notifications - Placement Portal</title>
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
            <h1>Manage Notifications</h1>
            <p style="color: #666666; margin-bottom: 2rem;">
                Post announcements for students
            </p>

            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Post New Notification -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Post New Notification</h3>
                </div>
                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label">Notification Message</label>
                        <textarea name="message" class="form-control" rows="4" 
                                  placeholder="Enter notification message for students..." required></textarea>
                    </div>
                    <button type="submit" name="post_notification" class="btn btn-primary">Post Notification</button>
                </form>
            </div>

            <!-- All Notifications -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Notifications</h3>
                </div>

                <?php if(mysqli_num_rows($notifications) > 0): ?>
                    <div style="display: grid; gap: 1rem;">
                        <?php while($notification = mysqli_fetch_assoc($notifications)): ?>
                            <div class="alert alert-info" style="display: flex; justify-content: space-between; align-items: start;">
                                <div style="flex: 1;">
                                    <strong><?php echo date('M d, Y H:i', strtotime($notification['date'])); ?></strong>
                                    <p style="margin: 0.5rem 0 0 0;"><?php echo $notification['message']; ?></p>
                                </div>
                                <a href="?delete=<?php echo $notification['notification_id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this notification?')">Delete</a>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p style="color: #666666; text-align: center; padding: 2rem;">No notifications posted yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
