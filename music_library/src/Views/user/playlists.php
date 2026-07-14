<div class="hero-section text-center py-5 mb-5" style="padding: 60px 0; background: linear-gradient(135deg, #0ea5e9 0%, #8b5cf6 100%);">
    <div class="container hero-content">
        <div class="d-inline-flex align-items-center justify-content-center bg-white text-primary rounded-circle mb-3 shadow" style="width: 70px; height: 70px;">
            <i class="bi bi-music-note-list fs-1"></i>
        </div>
        <h1 class="display-5 fw-bold mb-2">Your Playlists</h1>
        <p class="lead mb-0 opacity-75">Curate your perfect vibe.</p>
        <button type="button" class="btn btn-light btn-lg rounded-pill px-4 shadow-sm mt-4 text-primary fw-bold" data-bs-toggle="modal" data-bs-target="#createPlaylistModal">
          <i class="bi bi-plus-circle me-1"></i> New Playlist
        </button>
    </div>
</div>

<div class="container">
    <?= $msg ?>

    <div class="row g-4 mb-5">
        <?php foreach ($playlists as $pl): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-hover border-0 rounded-4 text-center p-2" style="background: var(--surface-color);">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center py-5">
                        <div class="mb-3">
                            <i class="bi bi-disc" style="font-size: 5rem; background: var(--brand-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-1 text-truncate w-100 px-3"><?= htmlspecialchars($pl['name']) ?></h4>
                        <p class="text-muted small mb-4">Created on <?= date('M j, Y', strtotime($pl['created_at'])) ?></p>
                        
                        <div class="d-flex gap-2 w-100 px-4 mt-auto">
                            <a href="<?= BASE_URL ?>/playlists/view/<?= $pl['playlist_id'] ?>" class="btn btn-primary rounded-pill flex-grow-1 shadow-sm fw-semibold">View Collection</a>
                            <a href="<?= BASE_URL ?>/playlists/delete/<?= $pl['playlist_id'] ?>" class="btn btn-outline-danger rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;" data-confirm="Delete this playlist?"><i class="bi bi-trash"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        
        <?php if(empty($playlists)): ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-journal-album text-muted mb-3 d-block" style="font-size: 4rem; opacity: 0.5;"></i>
                <h4 class="text-muted fw-bold">No playlists found</h4>
                <p class="text-muted">Create your first playlist by clicking the button above.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Create Playlist Modal -->
<div class="modal fade" id="createPlaylistModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow-lg" style="background: var(--surface-color);">
      <form action="<?= BASE_URL ?>/playlists/create" method="POST">
          <div class="modal-header border-0 pb-0 pt-4 px-4">
            <h5 class="modal-title fw-bold fs-4"><i class="bi bi-plus-circle-fill text-primary me-2"></i> Create Playlist</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <div class="mb-3">
                <label class="form-label text-muted fw-semibold small text-uppercase tracking-wider">Playlist Name</label>
                <input type="text" name="name" class="form-control form-control-lg rounded-pill px-4" required placeholder="e.g. Late Night Vibes">
            </div>
          </div>
          <div class="modal-footer border-0 pt-0 pb-4 px-4">
            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Create Playlist</button>
          </div>
      </form>
    </div>
  </div>
</div>
