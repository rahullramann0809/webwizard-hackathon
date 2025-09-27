<?php
$page_title = 'Student Dashboard';
include __DIR__ . '/../layouts/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="welcome-text"><i class="fas fa-tachometer-alt me-2"></i>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
            <a href="edit_profile.php" class="btn btn-primary">
                <i class="fas fa-user-edit me-2"></i>Edit Profile
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Profile Card -->
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Profile Information</h5>
            </div>
            <div class="card-body text-center">
                <?php if (!empty($user['profile_picture'])): ?>
                    <img src="../<?php echo htmlspecialchars($user['profile_picture']); ?>" 
                         class="rounded-circle mb-3" width="120" height="120" 
                         alt="Profile Picture">
                <?php else: ?>
                    <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 120px; height: 120px;">
                        <i class="fas fa-user fa-3x text-white"></i>
                    </div>
                <?php endif; ?>
                
                <h5><?php echo htmlspecialchars($user['name']); ?></h5>
                <p class="text-muted"><?php echo htmlspecialchars($user['email']); ?></p>
                
                <div class="text-start">
                    <?php if (!empty($user['phone'])): ?>
                        <p><i class="fas fa-phone me-2"></i><?php echo htmlspecialchars($user['phone']); ?></p>
                    <?php endif; ?>
                    
                    <?php if (!empty($user['address'])): ?>
                        <p><i class="fas fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($user['address']); ?></p>
                    <?php endif; ?>
                    
                    <?php if (!empty($user['date_of_birth'])): ?>
                        <p><i class="fas fa-birthday-cake me-2"></i><?php echo date('M d, Y', strtotime($user['date_of_birth'])); ?></p>
                    <?php endif; ?>
                    
                    <?php if (!empty($user['gender'])): ?>
                        <p><i class="fas fa-venus-mars me-2"></i><?php echo ucfirst($user['gender']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Account Information -->
    <div class="col-md-8 mb-4">
        <div class="card h-100">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Account Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-id-card me-2"></i>Student ID</h6>
                        <p class="text-muted"><?php echo $user['id']; ?></p>
                        
                        <h6><i class="fas fa-envelope me-2"></i>Email</h6>
                        <p class="text-muted"><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-calendar me-2"></i>Member Since</h6>
                        <p class="text-muted"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></p>
                        
                        <h6><i class="fas fa-shield-alt me-2"></i>Role</h6>
                        <p class="text-muted">
                            <span class="badge bg-success"><?php echo ucfirst($user['role']); ?></span>
                        </p>
                    </div>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-between">
                    <a href="edit_profile.php" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-2"></i>Edit Profile
                    </a>
                    <a href="../logout.php" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="edit_profile.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-user-edit fa-2x mb-2"></i><br>
                            Edit Profile
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="edit_profile.php#profile-picture" class="btn btn-outline-success w-100">
                            <i class="fas fa-camera fa-2x mb-2"></i><br>
                            Update Photo
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-outline-info w-100" onclick="window.print()">
                            <i class="fas fa-print fa-2x mb-2"></i><br>
                            Print Profile
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="../logout.php" class="btn btn-outline-danger w-100">
                            <i class="fas fa-sign-out-alt fa-2x mb-2"></i><br>
                            Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
