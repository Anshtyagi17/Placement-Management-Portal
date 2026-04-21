<?php
session_start();
require_once '../config.php';
is_logged_in('company');

$company_id = $_SESSION['company_id'];

// Get company details for eligibility criteria
$company_sql = "SELECT * FROM companies WHERE company_id = $company_id";
$company_result = mysqli_query($conn, $company_sql);
$company = mysqli_fetch_assoc($company_result);

// Get eligible students
$sql = "SELECT s.*, 
        (SELECT COUNT(*) FROM applications WHERE student_id = s.student_id AND company_id = $company_id) as has_applied
        FROM students s
        WHERE s.cgpa >= {$company['min_cgpa']}
        ORDER BY s.cgpa DESC";
$students = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eligible Students - Placement Portal</title>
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
            <h1>Eligible Students</h1>
            <p style="color: #666666; margin-bottom: 2rem;">
                Students meeting your criteria (Min CGPA: <?php echo $company['min_cgpa']; ?>)
            </p>

            <!-- Search Box -->
            <div class="card">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Search Students</label>
                    <input type="text" id="searchInput" class="form-control" 
                           placeholder="Search by name, roll no, department, or skills..." 
                           onkeyup="searchTable('searchInput', 'studentsTable')">
                </div>
            </div>

            <?php if(mysqli_num_rows($students) > 0): ?>
                <div class="table-container">
                    <table id="studentsTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Roll No</th>
                                <th>Department</th>
                                <th>CGPA</th>
                                <th>Skills</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Resume</th>
                                <th>Applied</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($student = mysqli_fetch_assoc($students)): ?>
                                <tr>
                                    <td><strong><?php echo $student['name']; ?></strong></td>
                                    <td><?php echo $student['roll_no']; ?></td>
                                    <td><?php echo $student['department']; ?></td>
                                    <td>
                                        <span class="badge badge-success">
                                            <?php echo $student['cgpa']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $student['skills']; ?></td>
                                    <td><?php echo $student['email']; ?></td>
                                    <td><?php echo $student['phone']; ?></td>
                                    <td>
                                        <?php if($student['resume']): ?>
                                            <a href="../uploads/<?php echo $student['resume']; ?>" 
                                               target="_blank" class="btn btn-sm btn-primary">View</a>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Not uploaded</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($student['has_applied'] > 0): ?>
                                            <span class="badge badge-success">✓ Yes</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">No</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Export Button -->
                <div style="margin-top: 1rem; text-align: right;">
                    <button onclick="exportTableToCSV('studentsTable', 'eligible_students.csv')" 
                            class="btn btn-success">Export to CSV</button>
                    <button onclick="printPage()" class="btn btn-secondary">Print</button>
                </div>

            <?php else: ?>
                <div class="card" style="text-align: center; padding: 3rem;">
                    <h3 style="color: #666666;">No Eligible Students Found</h3>
                    <p style="color: #999999;">No students meet your minimum CGPA requirement.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
