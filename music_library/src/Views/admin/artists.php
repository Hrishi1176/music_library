<div class="row">
    <div class="col-12 col-lg-4 mb-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-success text-white p-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i> Add Artist</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?= BASE_URL ?>/admin/artists">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Artist Name</label>
                        <input type="text" name="artist_name" class="form-control" required placeholder="e.g. The Beatles">
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold">Add Artist</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-dark text-white p-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-person-lines-fill me-2"></i> Manage Artists</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3">ID</th>
                                <th class="py-3">Name</th>
                                <th class="text-end px-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($artists as $art): ?>
                            <tr>
                                <td class="px-4"><?= $art['artist_id'] ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($art['artist_name']) ?></td>
                                <td class="text-end px-4">
                                    <a href="<?= BASE_URL ?>/admin/artists/delete/<?= $art['artist_id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" data-confirm="Delete this artist?"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($artists)): ?>
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">No artists found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
