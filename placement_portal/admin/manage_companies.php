<?php
session_start();
require_once '../config.php';
is_logged_in('admin');

$success = '';
$error = '';

// Handle delete
if(isset($_GET['delete'])) {
    $id = clean_input($_GET['delete']);
    $sql = "DELETE FROM companies WHERE company_id = $id";
    if(mysqli_query($conn, $sql)) {
        $success = "Company deleted successfully!";
    } else {
        $error = "Error deleting company: " . mysqli_error($conn);
    }
}

// Handle add/edit
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $company_name = clean_input($_POST['company_name']);
    $email = clean_input($_POST['email']);
    $job_role = clean_input($_POST['job_role']);
    $min_cgpa = clean_input($_POST['min_cgpa']);
    $skills_required = clean_input($_POST['skills_required']);
    $package = clean_input($_POST['package']);
    $drive_date = clean_input($_POST['drive_date']);
    $status = clean_input($_POST['status']);
    
    if(isset($_POST['company_id']) && !empty($_POST['company_id'])) {
        // Update existing company
        $id = clean_input($_POST['company_id']);
        $sql = "UPDATE companies SET company_name='$company_name', email='$email', job_role='$job_role', 
                min_cgpa='$min_cgpa', skills_required='$skills_required', package='$package', 
                drive_date='$drive_date', status='$status' 
                WHERE company_id = $id";
        $msg = "Company updated successfully!";
    } else {
        // Add new company
        $password = password_hash('password123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO companies (company_name, email, job_role, min_cgpa, skills_required, package, drive_date, status, password) 
                VALUES ('$company_name', '$email', '$job_role', '$min_cgpa', '$skills_required', '$package', '$drive_date', '$status', '$password')";
        $msg = "Company added successfully! Default password: password123";
    }
    
    if(mysqli_query($conn, $sql)) {
        $success = $msg;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Get edit data
$edit_company = null;
if(isset($_GET['edit'])) {
    $id = clean_input($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM companies WHERE company_id = $id");
    $edit_company = mysqli_fetch_assoc($result);
}

// Get all companies
$companies = mysqli_query($conn, "SELECT * FROM companies ORDER BY drive_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Companies - Placement Portal</title>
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
            <h1>Manage Companies</h1>

            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Add/Edit Form -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <?php echo $edit_company ? 'Edit Company' : 'Add New Company'; ?>
                    </h3>
                </div>
                <form method="POST" action="">
                    <?php if($edit_company): ?>
                        <input type="hidden" name="company_id" value="<?php echo $edit_company['company_id']; ?>">
                    <?php endif; ?>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">Company Name</label>
                            <input type="text" name="company_name" class="form-control" 
                                   value="<?php echo $edit_company ? $edit_company['company_name'] : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?php echo $edit_company ? $edit_company['email'] : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Job Role</label>
                            <input type="text" name="job_role" class="form-control" 
                                   value="<?php echo $edit_company ? $edit_company['job_role'] : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Minimum CGPA</label>
                            <input type="number" name="min_cgpa" class="form-control" step="0.01" min="0" max="10"
                                   value="<?php echo $edit_company ? $edit_company['min_cgpa'] : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Package</label>
                            <input type="text" name="package" class="form-control" 
                                   value="<?php echo $edit_company ? $edit_company['package'] : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Drive Date</label>
                            <input type="date" name="drive_date" class="form-control" 
                                   value="<?php echo $edit_company ? $edit_company['drive_date'] : ''; ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Skills Required (comma separated)</label>
                        <textarea name="skills_required" class="form-control" required><?php echo $edit_company ? $edit_company['skills_required'] : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control" required>
                            <option value="active" <?php echo ($edit_company && $edit_company['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($edit_company && $edit_company['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $edit_company ? 'Update Company' : 'Add Company'; ?>
                        </button>
                        <?php if($edit_company): ?>
                            <a href="manage_companies.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Companies List -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Companies</h3>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Company</th>
                                <th>Job Role</th>
                                <th>Min CGPA</th>
                                <th>Package</th>
                                <th>Drive Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($company = mysqli_fetch_assoc($companies)): ?>
                                <tr>
                                    <td><?php echo $company['company_id']; ?></td>
                                    <td><strong><?php echo $company['company_name']; ?></strong></td>
                                    <td><?php echo $company['job_role']; ?></td>
                                    <td><?php echo $company['min_cgpa']; ?></td>
                                    <td><?php echo $company['package']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($company['drive_date'])); ?></td>
                                    <td>
                                        <span class="badge <?php echo $company['status'] == 'active' ? 'badge-success' : 'badge-danger'; ?>">
                                            <?php echo ucfirst($company['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="?edit=<?php echo $company['company_id']; ?>" 
                                           class="btn btn-sm btn-primary">Edit</a>
                                        <a href="?delete=<?php echo $company['company_id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirmDelete('<?php echo $company['company_name']; ?>')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
