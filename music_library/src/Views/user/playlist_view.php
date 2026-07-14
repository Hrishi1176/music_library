<div class="hero-section text-center py-5 mb-5" style="padding: 60px 0; background: linear-gradient(135deg, #10b981 0%, #3b82f6 100%);">
    <div class="container hero-content">
        <h1 class="display-4 fw-bold mb-2"><i class="bi bi-disc me-2"></i> <?= htmlspecialchars($playlist['name']) ?></h1>
        <p class="lead mb-0 opacity-75"><?= count($songs) ?> songs in this collection</p>
        <a href="<?= BASE_URL ?>/playlists" class="btn btn-light btn-sm rounded-pill px-4 shadow-sm mt-4 text-primary fw-bold">
            <i class="bi bi-arrow-left me-1"></i> Back to Playlists
        </a>
    </div>
</div>

<div class="container mb-5">
    <div class="card shadow-hover border-0 rounded-4 overflow-hidden" style="background: var(--surface-color);">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light text-muted small text-uppercase tracking-wider border-bottom border-light">
                        <tr>
                            <th class="px-4 py-3" style="width: 50px;">#</th>
                            <th class="py-3">Track Details</th>
                            <th class="py-3" style="width: 350px;">Player</th>
                            <th class="text-end px-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php foreach ($songs as $index => $s): ?>
                        <tr>
                            <td class="px-4 text-muted fw-bold"><?= $index + 1 ?></td>
                            <td>
                                <div class="d-flex align-items-center py-2">
                                    <?php if($s['cover_image']): ?>
                                        <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($s['cover_image']) ?>" class="rounded-3 me-3 object-fit-cover shadow-sm" width="50" height="50">
                                    <?php else: ?>
                                        <div class="bg-primary text-white d-inline-flex align-items-center justify-content-center rounded-3 me-3 shadow-sm" style="width:50px; height:50px; background: var(--brand-gradient) !important;"><i class="bi bi-music-note fs-4"></i></div>
                                    <?php endif; ?>
                                    <div>
                                        <div class="fw-bold fs-6 text-truncate" style="max-width: 250px;" title="<?= htmlspecialchars($s['title']) ?>"><?= htmlspecialchars($s['title']) ?></div>
                                        <div class="text-muted small"><i class="bi bi-person-fill"></i> <?= htmlspecialchars($s['artist_name']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <audio controls class="w-100 song-audio" style="height:38px;" controlsList="nodownload" data-id="<?= $s['song_id'] ?>">
                                    <source src="<?= BASE_URL ?>/uploads/songs/<?= htmlspecialchars($s['song_file']) ?>" type="audio/mpeg">
                                </audio>
                            </td>
                            <td class="text-end px-4">
                                <a href="<?= BASE_URL ?>/playlists/<?= $playlist['playlist_id'] ?>/remove/<?= $s['song_id'] ?>" class="btn btn-sm btn-outline-danger rounded-circle d-inline-flex align-items-center justify-content-center" style="width:36px; height:36px;" title="Remove from playlist" data-confirm="Remove track from playlist?">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($songs)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted my-4">
                                    <i class="bi bi-music-note-beamed fs-1 d-block mb-3 opacity-50"></i>
                                    <h4 class="fw-bold">This playlist is empty</h4>
                                    <p class="mb-0">Browse music and add songs to this playlist.</p>
                                    <a href="<?= BASE_URL ?>/" class="btn btn-primary rounded-pill mt-4 px-5 shadow-sm">Browse Music</a>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
