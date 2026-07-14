<div class="row justify-content-center mt-4">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 rounded-4 shadow-hover" style="background: var(--surface-color);">
            <div class="card-header bg-transparent border-0 pt-4 pb-0 text-center">
                <div class="d-inline-flex align-items-center justify-content-center text-white rounded-circle mb-3 shadow" style="width: 80px; height: 80px; background: var(--brand-gradient);">
                    <i class="bi bi-person-fill" style="font-size: 2.5rem;"></i>
                </div>
                <h3 class="fw-bold mb-1">Your Profile</h3>
                <p class="text-muted">Manage your personal information</p>
            </div>
            
            <div class="card-body p-4 p-md-5 pt-2">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger border-0 rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success border-0 rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>/profile">
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase tracking-wider">Full Name</label>
                        <input type="text" name="name" class="form-control form-control-lg rounded-pill px-4" required value="<?= htmlspecialchars($user['name']) ?>">
                    </div>
                    <div class="mb-5">
                        <label class="form-label text-muted fw-semibold small text-uppercase tracking-wider">Email Address</label>
                        <input type="email" class="form-control form-control-lg rounded-pill px-4" value="<?= htmlspecialchars($user['email']) ?>" disabled readonly>
                        <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Email cannot be changed.</div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm"><i class="bi bi-save me-2"></i> Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
