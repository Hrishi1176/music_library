<div class="row">
    <div class="col-12 col-lg-4 mb-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-danger text-white p-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i> Add Album</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?= BASE_URL ?>/admin/albums" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Album Title</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. Abbey Road">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Artist</label>
                        <select name="artist_id" class="form-select" required>
                            <option value="">-- Select Artist --</option>
                            <?php foreach ($artists as $art): ?>
                                <option value="<?= $art['artist_id'] ?>"><?= htmlspecialchars($art['artist_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Release Year</label>
                        <input type="number" name="release_year" class="form-control" value="<?= date('Y') ?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold">Cover Image</label>
                        <input type="file" name="cover_image" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-danger w-100 fw-bold">Add Album</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-dark text-white p-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-journal-album me-2"></i> Manage Albums</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3">Cover</th>
                                <th class="py-3">Title</th>
                                <th class="py-3">Artist</th>
                                <th class="py-3">Year</th>
                                <th class="text-end px-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($albums as $alb): ?>
                            <tr>
                                <td class="px-4">
                                    <?php if($alb['cover_image']): ?>
                                        <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($alb['cover_image']) ?>" width="40" height="40" class="rounded object-fit-cover shadow-sm">
                                    <?php else: ?>
                                        <span class="bg-secondary text-white d-inline-flex align-items-center justify-content-center rounded shadow-sm" style="width:40px; height:40px;"><i class="bi bi-disc"></i></span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold"><?= htmlspecialchars($alb['title']) ?></td>
                                <td><?= htmlspecialchars($alb['artist_name']) ?></td>
                                <td><?= htmlspecialchars($alb['release_year']) ?></td>
                                <td class="text-end px-4">
                                    <a href="<?= BASE_URL ?>/admin/albums/delete/<?= $alb['album_id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" data-confirm="Delete this album?"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($albums)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No albums found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
