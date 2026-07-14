<div class="row justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="col-md-6 col-lg-5 col-xl-4">
        <div class="card border-0 rounded-4 shadow-hover" style="background: var(--glass-bg); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid var(--glass-border);">
            <div class="card-body p-5">
                <div class="text-center mb-5">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3 shadow-sm" style="width: 60px; height: 60px;">
                        <i class="bi bi-person-fill fs-2"></i>
                    </div>
                    <h2 class="fw-bold mb-1">Welcome Back</h2>
                    <p class="text-muted">Sign in to continue to Music Library</p>
                </div>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger border-0 rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <form method="POST" action="<?= BASE_URL ?>/login">
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase tracking-wider">Email Address</label>
                        <input type="email" name="email" class="form-control form-control-lg rounded-pill px-4" required value="<?= htmlspecialchars($email ?? '') ?>" placeholder="name@example.com">
                    </div>
                    <div class="mb-5">
                        <label class="form-label text-muted fw-semibold small text-uppercase tracking-wider">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg rounded-pill px-4" required placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm mb-4">Sign In</button>
                </form>
                
                <div class="text-center">
                    <p class="text-muted mb-0">Don't have an account? <a href="<?= BASE_URL ?>/register" class="text-primary text-decoration-none fw-semibold">Create one</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
