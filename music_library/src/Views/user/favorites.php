<div class="hero-section text-center py-5 mb-5" style="padding: 60px 0;">
    <div class="container hero-content">
        <div class="d-inline-flex align-items-center justify-content-center bg-white text-danger rounded-circle mb-3 shadow" style="width: 70px; height: 70px;">
            <i class="bi bi-heart-fill fs-1" style="margin-top: 5px;"></i>
        </div>
        <h1 class="display-5 fw-bold mb-2">Your Favorites</h1>
        <p class="lead mb-0 opacity-75">Songs you love, all in one place.</p>
    </div>
</div>

<div class="container">
    <?= $msg ?>
    
    <div class="row g-4 mb-5">
        <?php foreach ($favorites as $s): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 music-card shadow-sm border-0">
                    <div class="row g-0 h-100">
                        <div class="col-4">
                            <?php if ($s['cover_image']): ?>
                                <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($s['cover_image']) ?>" class="img-fluid rounded-start h-100 object-fit-cover" alt="Cover">
                            <?php else: ?>
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100 rounded-start"><i class="bi bi-music-note" style="font-size: 3rem;"></i></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-8">
                            <div class="card-body py-2 d-flex flex-column h-100">
                                <h6 class="card-title text-truncate fw-bold mb-1" title="<?= htmlspecialchars($s['title']) ?>"><?= htmlspecialchars($s['title']) ?></h6>
                                <small class="card-text text-muted d-block mb-2"><i class="bi bi-person-fill"></i> <?= htmlspecialchars($s['artist_name']) ?></small>
                                <audio controls class="w-100 mt-auto song-audio" style="height:35px;" controlsList="nodownload" data-id="<?= $s['song_id'] ?>">
                                    <source src="<?= BASE_URL ?>/uploads/songs/<?= htmlspecialchars($s['song_file']) ?>" type="audio/mpeg">
                                </audio>
                                <div class="d-flex justify-content-end mt-2">
                                    <a href="<?= BASE_URL ?>/favorites/remove/<?= $s['song_id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3"><i class="bi bi-heartbreak"></i> Remove</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        
        <?php if(empty($favorites)): ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-heart-break text-muted mb-3 d-block" style="font-size: 4rem; opacity: 0.5;"></i>
                <h4 class="text-muted fw-bold">No favorites yet</h4>
                <p class="text-muted">Start liking songs to see them here.</p>
                <a href="<?= BASE_URL ?>/" class="btn btn-primary rounded-pill px-4 mt-2">Discover Music</a>
            </div>
        <?php endif; ?>
    </div>
</div>
