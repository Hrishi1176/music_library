<div class="row mb-4 align-items-center">
    <div class="col-sm-8">
        <h2 class="fw-bold mb-0"><i class="bi bi-music-note-list me-2"></i> Manage Songs</h2>
    </div>
    <div class="col-sm-4 text-sm-end mt-3 mt-sm-0">
        <a href="<?= BASE_URL ?>/admin/songs/add" class="btn btn-primary fw-bold shadow-sm"><i class="bi bi-plus-circle me-1"></i> Add New Song</a>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="px-4 py-3">Cover</th>
                        <th class="py-3">Title</th>
                        <th class="py-3">Artist</th>
                        <th class="py-3">Album</th>
                        <th class="py-3">Genre</th>
                        <th class="py-3"><i class="bi bi-play-circle"></i> Plays</th>
                        <th class="text-end px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($songs as $s): ?>
                    <tr>
                        <td class="px-4">
                            <?php if($s['cover_image']): ?>
                                <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($s['cover_image']) ?>" width="48" height="48" class="rounded object-fit-cover shadow-sm">
                            <?php else: ?>
                                <div class="bg-secondary text-white d-inline-flex align-items-center justify-content-center rounded shadow-sm" style="width:48px; height:48px;"><i class="bi bi-music-note"></i></div>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold"><?= htmlspecialchars($s['title']) ?></td>
                        <td><?= htmlspecialchars($s['artist_name']) ?></td>
                        <td><?= htmlspecialchars($s['album_title'] ?? 'Single') ?></td>
                        <td><span class="badge bg-info text-dark"><?= htmlspecialchars($s['genre_name']) ?></span></td>
                        <td><?= $s['play_count'] ?></td>
                        <td class="text-end px-4">
                            <a href="<?= BASE_URL ?>/admin/songs/edit/<?= $s['song_id'] ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3 me-1"><i class="bi bi-pencil"></i> Edit</a>
                            <a href="<?= BASE_URL ?>/admin/songs/delete/<?= $s['song_id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" data-confirm="Delete this song completely?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($songs)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">No songs found. Click 'Add New Song' to get started.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
