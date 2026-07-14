<div class="row">
    <div class="col-12 col-lg-4 mb-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-primary text-white p-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i> Add Genre</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?= BASE_URL ?>/admin/genres">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Genre Name</label>
                        <input type="text" name="genre_name" class="form-control" required placeholder="e.g. Rock, Pop, Jazz">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Add Genre</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-dark text-white p-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-tags-fill me-2"></i> Manage Genres</h5>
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
                            <?php foreach ($genres as $gen): ?>
                            <tr>
                                <td class="px-4"><?= $gen['genre_id'] ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($gen['genre_name']) ?></td>
                                <td class="text-end px-4">
                                    <a href="<?= BASE_URL ?>/admin/genres/delete/<?= $gen['genre_id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" data-confirm="Delete this genre?"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($genres)): ?>
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">No genres found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
