<?php
$page_title = 'Admin Dashboard';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="welcome-text"><i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard</h2>
            <div class="d-flex align-items-center">
                <div class="text-muted me-3">
                    Welcome, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
                </div>
                <div class="badge bg-gradient-primary fs-6">
                    <i class="fas fa-crown me-1"></i>Administrator
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo count($students); ?></h4>
                        <p class="mb-0">Total Students</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo count(array_filter($students, function($s) { return !empty($s['profile_picture']); })); ?></h4>
                        <p class="mb-0">With Photos</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-camera fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo count(array_filter($students, function($s) { return !empty($s['phone']); })); ?></h4>
                        <p class="mb-0">With Phone</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-phone fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo count(array_filter($students, function($s) { return $s['role'] === 'student'; })); ?></h4>
                        <p class="mb-0">Students</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-graduation-cap fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-primary w-100" onclick="document.querySelector('input[name=search]').focus()">
                            <i class="fas fa-search fa-2x mb-2"></i><br>
                            Search Students
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-success w-100" onclick="exportStudents()">
                            <i class="fas fa-download fa-2x mb-2"></i><br>
                            Export Data
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-info w-100" onclick="window.print()">
                            <i class="fas fa-print fa-2x mb-2"></i><br>
                            Print Report
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="../register.php" class="btn btn-outline-warning w-100">
                            <i class="fas fa-user-plus fa-2x mb-2"></i><br>
                            Add Student
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search and Actions -->
<div class="row mb-4">
    <div class="col-md-6">
        <form method="GET" class="d-flex">
            <input type="text" class="form-control me-2" name="search" 
                   placeholder="Search by name, email, or ID..." 
                   value="<?php echo htmlspecialchars($search_term); ?>">
            <button type="submit" class="btn btn-outline-primary">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
    <div class="col-md-6 text-end">
        <div class="btn-group">
            <button class="btn btn-success" onclick="exportStudents()">
                <i class="fas fa-download me-2"></i>Export CSV
            </button>
            <button class="btn btn-info" onclick="exportJSON()">
                <i class="fas fa-file-code me-2"></i>Export JSON
            </button>
        </div>
    </div>
</div>

<!-- Students Table -->
<div class="card">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Students List</h5>
    </div>
    <div class="card-body p-0">
        <?php if (empty($students)): ?>
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No students found</h5>
                <p class="text-muted">No students match your search criteria.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Gender</th>
                            <th>DOB</th>
                            <th>Joined</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-primary"><?php echo $student['id']; ?></span>
                                </td>
                                <td>
                                    <?php if (!empty($student['profile_picture'])): ?>
                                        <img src="../<?php echo htmlspecialchars($student['profile_picture']); ?>" 
                                             class="rounded-circle" width="40" height="40" alt="Profile"
                                             title="Profile Picture">
                                    <?php else: ?>
                                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;" title="No Photo">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($student['name']); ?></strong>
                                </td>
                                <td>
                                    <a href="mailto:<?php echo htmlspecialchars($student['email']); ?>" 
                                       class="text-decoration-none">
                                        <?php echo htmlspecialchars($student['email']); ?>
                                    </a>
                                </td>
                                <td>
                                    <?php if (!empty($student['phone'])): ?>
                                        <a href="tel:<?php echo htmlspecialchars($student['phone']); ?>" 
                                           class="text-decoration-none">
                                            <?php echo htmlspecialchars($student['phone']); ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($student['address'])): ?>
                                        <span title="<?php echo htmlspecialchars($student['address']); ?>">
                                            <?php echo strlen($student['address']) > 30 ? 
                                                substr(htmlspecialchars($student['address']), 0, 30) . '...' : 
                                                htmlspecialchars($student['address']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($student['gender'])): ?>
                                        <span class="badge bg-info">
                                            <i class="fas fa-<?php echo $student['gender'] === 'male' ? 'mars' : ($student['gender'] === 'female' ? 'venus' : 'genderless'); ?> me-1"></i>
                                            <?php echo ucfirst($student['gender']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($student['date_of_birth'])): ?>
                                        <?php 
                                        $dob = new DateTime($student['date_of_birth']);
                                        $age = $dob->diff(new DateTime())->y;
                                        ?>
                                        <span title="Age: <?php echo $age; ?> years">
                                            <?php echo date('M d, Y', strtotime($student['date_of_birth'])); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span title="<?php echo date('M d, Y H:i', strtotime($student['created_at'])); ?>">
                                        <?php echo date('M d, Y', strtotime($student['created_at'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                    $profileComplete = 0;
                                    $totalFields = 5; // name, email, phone, address, gender
                                    if (!empty($student['phone'])) $profileComplete++;
                                    if (!empty($student['address'])) $profileComplete++;
                                    if (!empty($student['gender'])) $profileComplete++;
                                    if (!empty($student['date_of_birth'])) $profileComplete++;
                                    if (!empty($student['profile_picture'])) $profileComplete++;
                                    
                                    $completionPercentage = ($profileComplete / $totalFields) * 100;
                                    ?>
                                    <?php if ($completionPercentage >= 80): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Complete
                                        </span>
                                    <?php elseif ($completionPercentage >= 50): ?>
                                        <span class="badge bg-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Partial
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i>Incomplete
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="edit_student.php?id=<?php echo $student['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Edit Student">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-info" 
                                                onclick="viewStudent(<?php echo $student['id']; ?>)" 
                                                title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="deleteStudent(<?php echo $student['id']; ?>, '<?php echo htmlspecialchars($student['name']); ?>')" 
                                                title="Delete Student">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- View Student Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title"><i class="fas fa-user me-2"></i>Student Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="studentDetails">
                <!-- Student details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="editStudentBtn">
                    <i class="fas fa-edit me-1"></i>Edit Student
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete student <strong id="studentName"></strong>?</p>
                <p class="text-danger"><small>This action cannot be undone and will permanently remove all student data.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="delete_student">
                    <input type="hidden" name="student_id" id="studentId">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Delete Student
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Global variables
let currentStudentId = null;

function deleteStudent(id, name) {
    document.getElementById('studentId').value = id;
    document.getElementById('studentName').textContent = name;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function viewStudent(id) {
    currentStudentId = id;
    
    // Find the student row
    const row = document.querySelector(`tr:has(td:first-child .badge:contains("${id}"))`);
    if (!row) {
        alert('Student not found');
        return;
    }
    
    const cells = Array.from(row.querySelectorAll('td'));
    const studentData = {
        id: cells[0].textContent.trim(),
        name: cells[2].textContent.trim(),
        email: cells[3].textContent.trim(),
        phone: cells[4].textContent.trim(),
        address: cells[5].getAttribute('title') || cells[5].textContent.trim(),
        gender: cells[6].textContent.trim(),
        dob: cells[7].textContent.trim(),
        joined: cells[8].textContent.trim(),
        status: cells[9].textContent.trim()
    };
    
    // Populate modal
    const modalBody = document.getElementById('studentDetails');
    modalBody.innerHTML = `
        <div class="row">
            <div class="col-md-4 text-center">
                ${cells[1].innerHTML}
                <h5 class="mt-2">${studentData.name}</h5>
                <span class="badge bg-primary">ID: ${studentData.id}</span>
            </div>
            <div class="col-md-8">
                <div class="row">
                    <div class="col-6 mb-3">
                        <h6><i class="fas fa-envelope me-2"></i>Email</h6>
                        <p class="text-muted">${studentData.email}</p>
                    </div>
                    <div class="col-6 mb-3">
                        <h6><i class="fas fa-phone me-2"></i>Phone</h6>
                        <p class="text-muted">${studentData.phone}</p>
                    </div>
                    <div class="col-6 mb-3">
                        <h6><i class="fas fa-venus-mars me-2"></i>Gender</h6>
                        <p class="text-muted">${studentData.gender}</p>
                    </div>
                    <div class="col-6 mb-3">
                        <h6><i class="fas fa-birthday-cake me-2"></i>Date of Birth</h6>
                        <p class="text-muted">${studentData.dob}</p>
                    </div>
                    <div class="col-12 mb-3">
                        <h6><i class="fas fa-map-marker-alt me-2"></i>Address</h6>
                        <p class="text-muted">${studentData.address}</p>
                    </div>
                    <div class="col-6 mb-3">
                        <h6><i class="fas fa-calendar me-2"></i>Joined</h6>
                        <p class="text-muted">${studentData.joined}</p>
                    </div>
                    <div class="col-6 mb-3">
                        <h6><i class="fas fa-info-circle me-2"></i>Profile Status</h6>
                        <p class="text-muted">${studentData.status}</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Set edit button action
    document.getElementById('editStudentBtn').onclick = function() {
        window.location.href = `edit_student.php?id=${id}`;
    };
    
    new bootstrap.Modal(document.getElementById('viewModal')).show();
}

function exportStudents() {
    // Enhanced CSV export with better formatting
    const table = document.querySelector('table');
    const rows = Array.from(table.querySelectorAll('tr'));
    const csvContent = rows.map(row => 
        Array.from(row.querySelectorAll('th, td'))
            .map(cell => {
                let text = cell.textContent.trim();
                // Clean up text content
                text = text.replace(/\n/g, ' ').replace(/\s+/g, ' ');
                return `"${text}"`;
            })
            .join(',')
    ).join('\n');
    
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `students_${new Date().toISOString().split('T')[0]}.csv`;
    a.click();
    window.URL.revokeObjectURL(url);
}

function exportJSON() {
    // Enhanced JSON export
    const table = document.querySelector('table');
    const rows = Array.from(table.querySelectorAll('tbody tr'));
    const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim());
    
    const jsonData = rows.map(row => {
        const cells = Array.from(row.querySelectorAll('td'));
        const obj = {};
        headers.forEach((header, index) => {
            if (cells[index]) {
                let text = cells[index].textContent.trim();
                // Clean up text content
                text = text.replace(/\n/g, ' ').replace(/\s+/g, ' ');
                obj[header] = text;
            }
        });
        return obj;
    });
    
    const blob = new Blob([JSON.stringify(jsonData, null, 2)], { type: 'application/json;charset=utf-8;' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `students_${new Date().toISOString().split('T')[0]}.json`;
    a.click();
    window.URL.revokeObjectURL(url);
}

// Enhanced search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    
    // Add loading states to buttons
    const exportButtons = document.querySelectorAll('button[onclick*="export"]');
    exportButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Exporting...';
            this.disabled = true;
            
            setTimeout(() => {
                this.innerHTML = originalText;
                this.disabled = false;
            }, 2000);
        });
    });
});

// Form validation for search
function validateSearch() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput && searchInput.value.trim().length < 2 && searchInput.value.trim().length > 0) {
        alert('Search term must be at least 2 characters long.');
        return false;
    }
    return true;
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
