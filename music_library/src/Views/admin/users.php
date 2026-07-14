<div class="row mb-5 align-items-center mt-3">
    <div class="col">
        <h2 class="fw-bold mb-0 text-gradient"><i class="bi bi-people-fill me-2 text-dark" data-bs-theme="dark" style="color:var(--text-main)!important;"></i> Manage Users</h2>
        <p class="text-muted mb-0 mt-1">View and manage registered listeners</p>
    </div>
</div>

<div class="card shadow-hover border-0 rounded-4 overflow-hidden" style="background: var(--surface-color);">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light text-muted small text-uppercase tracking-wider border-bottom border-light">
                    <tr>
                        <th class="px-4 py-3 text-center" style="width: 80px;">ID</th>
                        <th class="py-3">Name</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Joined</th>
                        <th class="text-end px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="px-4 text-center text-muted fw-bold">#<?= $u['id'] ?></td>
                        <td>
                            <div class="d-flex align-items-center py-2">
                                <div class="d-inline-flex align-items-center justify-content-center text-white rounded-circle me-3 shadow-sm" style="width: 40px; height: 40px; background: var(--brand-gradient);">
                                    <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                </div>
                                <span class="fw-bold"><?= htmlspecialchars($u['name']) ?></span>
                            </div>
                        </td>
                        <td class="text-muted"><?= htmlspecialchars($u['email']) ?></td>
                        <td class="text-muted"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                        <td class="text-end px-4">
                            <a href="<?= BASE_URL ?>/admin/users/delete/<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm" style="width:36px; height:36px;" title="Delete User" data-confirm="Delete this user? All their playlists and favorites will also be deleted.">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($users)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="text-muted my-4">
                                <i class="bi bi-people fs-1 d-block mb-3 opacity-50"></i>
                                <h5 class="fw-bold">No Users Found</h5>
                                <p class="mb-0">There are no registered listeners yet.</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
