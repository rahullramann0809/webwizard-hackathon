<?php
$page_title = 'Access Forbidden';
include 'views/layouts/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 text-center">
        <div class="card">
            <div class="card-body py-5">
                <i class="fas fa-ban fa-5x text-danger mb-4"></i>
                <h1 class="display-4">403</h1>
                <h2 class="mb-4">Access Forbidden</h2>
                <p class="text-muted mb-4">You don't have permission to access this resource.</p>
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-home me-2"></i>Go Home
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
