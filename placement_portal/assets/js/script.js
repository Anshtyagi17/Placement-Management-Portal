/**
 * Placement Portal - JavaScript Validation
 * Form validations and interactive features
 */

// Email validation
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Phone validation (10 digits)
function validatePhone(phone) {
    const re = /^[0-9]{10}$/;
    return re.test(phone);
}

// CGPA validation (0.0 to 10.0)
function validateCGPA(cgpa) {
    const num = parseFloat(cgpa);
    return !isNaN(num) && num >= 0 && num <= 10;
}

// Roll number validation
function validateRollNo(rollNo) {
    return rollNo.trim().length >= 5;
}

// Password strength check
function checkPasswordStrength(password) {
    if (password.length < 6) {
        return { strong: false, message: 'Password must be at least 6 characters' };
    }
    return { strong: true, message: 'Password is strong' };
}

// Form validation for student registration
function validateStudentForm() {
    const name = document.getElementById('name').value.trim();
    const rollNo = document.getElementById('roll_no').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const cgpa = document.getElementById('cgpa').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    // Name validation
    if (name.length < 3) {
        alert('Name must be at least 3 characters long');
        return false;
    }
    
    // Roll number validation
    if (!validateRollNo(rollNo)) {
        alert('Please enter a valid roll number (minimum 5 characters)');
        return false;
    }
    
    // Email validation
    if (!validateEmail(email)) {
        alert('Please enter a valid email address');
        return false;
    }
    
    // Phone validation
    if (!validatePhone(phone)) {
        alert('Please enter a valid 10-digit phone number');
        return false;
    }
    
    // CGPA validation
    if (!validateCGPA(cgpa)) {
        alert('Please enter a valid CGPA between 0.0 and 10.0');
        return false;
    }
    
    // Password validation
    const passwordCheck = checkPasswordStrength(password);
    if (!passwordCheck.strong) {
        alert(passwordCheck.message);
        return false;
    }
    
    // Confirm password
    if (password !== confirmPassword) {
        alert('Passwords do not match');
        return false;
    }
    
    return true;
}

// Form validation for company registration
function validateCompanyForm() {
    const companyName = document.getElementById('company_name').value.trim();
    const email = document.getElementById('email').value.trim();
    const jobRole = document.getElementById('job_role').value.trim();
    const minCgpa = document.getElementById('min_cgpa').value;
    const packageAmount = document.getElementById('package').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    // Company name validation
    if (companyName.length < 3) {
        alert('Company name must be at least 3 characters long');
        return false;
    }
    
    // Email validation
    if (!validateEmail(email)) {
        alert('Please enter a valid email address');
        return false;
    }
    
    // Job role validation
    if (jobRole.length < 3) {
        alert('Please enter a valid job role');
        return false;
    }
    
    // CGPA validation
    if (!validateCGPA(minCgpa)) {
        alert('Please enter a valid minimum CGPA between 0.0 and 10.0');
        return false;
    }
    
    // Package validation
    if (packageAmount.length < 3) {
        alert('Please enter package details');
        return false;
    }
    
    // Password validation
    const passwordCheck = checkPasswordStrength(password);
    if (!passwordCheck.strong) {
        alert(passwordCheck.message);
        return false;
    }
    
    // Confirm password
    if (password !== confirmPassword) {
        alert('Passwords do not match');
        return false;
    }
    
    return true;
}

// Confirm delete action
function confirmDelete(name) {
    return confirm(`Are you sure you want to delete ${name}?`);
}

// Confirm application
function confirmApplication(companyName) {
    return confirm(`Are you sure you want to apply to ${companyName}?`);
}

// Show loading spinner
function showLoading() {
    const loader = document.createElement('div');
    loader.id = 'loading-spinner';
    loader.innerHTML = '<div class="spinner"></div>';
    loader.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:9999;';
    document.body.appendChild(loader);
}

// Hide loading spinner
function hideLoading() {
    const loader = document.getElementById('loading-spinner');
    if (loader) {
        loader.remove();
    }
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.animation = 'slideUp 0.3s ease';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});

// File upload validation (PDF only for resume)
function validateFileUpload(input) {
    const file = input.files[0];
    if (file) {
        const fileType = file.type;
        const fileSize = file.size / 1024 / 1024; // Convert to MB
        
        if (fileType !== 'application/pdf') {
            alert('Only PDF files are allowed for resume upload');
            input.value = '';
            return false;
        }
        
        if (fileSize > 5) {
            alert('File size must be less than 5MB');
            input.value = '';
            return false;
        }
    }
    return true;
}

// Real-time CGPA validation
function validateCGPAInput(input) {
    const value = parseFloat(input.value);
    if (isNaN(value) || value < 0 || value > 10) {
        input.style.borderColor = 'red';
        return false;
    } else {
        input.style.borderColor = '#10b981';
        return true;
    }
}

// Search functionality for tables
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const filter = input.value.toUpperCase();
    const table = document.getElementById(tableId);
    const tr = table.getElementsByTagName('tr');
    
    for (let i = 1; i < tr.length; i++) {
        let found = false;
        const td = tr[i].getElementsByTagName('td');
        
        for (let j = 0; j < td.length; j++) {
            if (td[j]) {
                const txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        
        tr[i].style.display = found ? '' : 'none';
    }
}

// Print function
function printPage() {
    window.print();
}

// Export table to CSV
function exportTableToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    for (let i = 0; i < rows.length; i++) {
        const row = [];
        const cols = rows[i].querySelectorAll('td, th');
        
        for (let j = 0; j < cols.length; j++) {
            row.push(cols[j].innerText);
        }
        
        csv.push(row.join(','));
    }
    
    downloadCSV(csv.join('\n'), filename);
}

function downloadCSV(csv, filename) {
    const csvFile = new Blob([csv], { type: 'text/csv' });
    const downloadLink = document.createElement('a');
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}
