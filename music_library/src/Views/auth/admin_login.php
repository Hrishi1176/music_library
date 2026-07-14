<div class="row justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="col-md-5 col-lg-4">
        <div class="card border-0 rounded-4 shadow-hover position-relative overflow-hidden" style="background: var(--glass-bg); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid var(--glass-border);">
            <div class="position-absolute top-0 start-0 w-100" style="height: 4px; background: linear-gradient(90deg, #ef4444, #f97316);"></div>
            <div class="card-body p-5">
                <div class="text-center mb-5">
                    <i class="bi bi-shield-lock-fill text-danger mb-3 d-block" style="font-size: 3.5rem; filter: drop-shadow(0 4px 6px rgba(239, 68, 68, 0.4));"></i>
                    <h3 class="fw-bold mb-1">Admin Portal</h3>
                    <p class="text-muted small text-uppercase tracking-wider">Authorized Personnel Only</p>
                </div>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger border-0 rounded-3"><i class="bi bi-exclamation-circle-fill me-2"></i> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <form method="POST" action="<?= BASE_URL ?>/admin/login">
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase tracking-wider">Username</label>
                        <input type="text" name="username" class="form-control form-control-lg rounded-pill px-4" required value="<?= htmlspecialchars($username ?? '') ?>" placeholder="admin">
                    </div>
                    <div class="mb-5">
                        <label class="form-label text-muted fw-semibold small text-uppercase tracking-wider">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg rounded-pill px-4" required placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn btn-danger btn-lg w-100 rounded-pill shadow-sm mb-4" style="background: linear-gradient(135deg, #ef4444, #dc2626); border: none;">Secure Login</button>
                </form>
                <div class="text-center">
                    <a href="<?= BASE_URL ?>/" class="text-decoration-none text-muted hover-opacity-100 transition-all"><i class="bi bi-arrow-left"></i> Return to Site</a>
                </div>
            </div>
        </div>
    </div>
</div>
