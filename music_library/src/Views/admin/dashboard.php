<div class="row mb-5 align-items-center mt-3">
    <div class="col">
        <h2 class="fw-bold mb-0 text-gradient"><i class="bi bi-speedometer2 me-2 text-dark" data-bs-theme="dark" style="color:var(--text-main)!important;"></i> Admin Dashboard</h2>
        <p class="text-muted mb-0 mt-1">Platform overview and statistics</p>
    </div>
</div>

<div class="row g-4 mb-5">
    <!-- Total Songs -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card text-white shadow-hover h-100 border-0 rounded-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);">
            <i class="bi bi-music-note-list position-absolute text-white opacity-25" style="font-size: 8rem; right: -20px; bottom: -30px; transform: rotate(-15deg);"></i>
            <div class="card-body p-4 position-relative z-1">
                <h6 class="card-title text-uppercase tracking-wider fw-bold mb-3 opacity-75">Total Songs</h6>
                <h2 class="display-4 fw-bold mb-0"><?= $songsCount ?></h2>
            </div>
            <div class="card-footer bg-transparent border-0 p-4 pt-0 position-relative z-1">
                <a href="<?= BASE_URL ?>/admin/songs/add" class="btn btn-light btn-sm rounded-pill text-primary fw-bold shadow-sm px-3">Add Song <i class="bi bi-plus-circle ms-1"></i></a>
            </div>
        </div>
    </div>
    
    <!-- Total Artists -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card text-white shadow-hover h-100 border-0 rounded-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <i class="bi bi-person-lines-fill position-absolute text-white opacity-25" style="font-size: 7rem; right: -10px; bottom: -20px; transform: rotate(-10deg);"></i>
            <div class="card-body p-4 position-relative z-1">
                <h6 class="card-title text-uppercase tracking-wider fw-bold mb-3 opacity-75">Total Artists</h6>
                <h2 class="display-4 fw-bold mb-0"><?= $artistsCount ?></h2>
            </div>
            <div class="card-footer bg-transparent border-0 p-4 pt-0 position-relative z-1">
                <a href="<?= BASE_URL ?>/admin/artists" class="btn btn-light btn-sm rounded-pill text-success fw-bold shadow-sm px-3">Manage <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <!-- Albums -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card text-white shadow-hover h-100 border-0 rounded-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);">
            <i class="bi bi-journal-album position-absolute text-white opacity-25" style="font-size: 7rem; right: -10px; bottom: -20px; transform: rotate(-10deg);"></i>
            <div class="card-body p-4 position-relative z-1">
                <h6 class="card-title text-uppercase tracking-wider fw-bold mb-3 opacity-75">Total Albums</h6>
                <h2 class="display-4 fw-bold mb-0"><?= $albumsCount ?></h2>
            </div>
            <div class="card-footer bg-transparent border-0 p-4 pt-0 position-relative z-1">
                <a href="<?= BASE_URL ?>/admin/albums" class="btn btn-light btn-sm rounded-pill text-danger fw-bold shadow-sm px-3">Manage <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
    
    <!-- Genres -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card text-white shadow-hover h-100 border-0 rounded-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <i class="bi bi-tags-fill position-absolute text-white opacity-25" style="font-size: 7rem; right: -10px; bottom: -20px; transform: rotate(-10deg);"></i>
            <div class="card-body p-4 position-relative z-1">
                <h6 class="card-title text-uppercase tracking-wider fw-bold mb-3 opacity-75">Total Genres</h6>
                <h2 class="display-4 fw-bold mb-0"><?= $genresCount ?></h2>
            </div>
            <div class="card-footer bg-transparent border-0 p-4 pt-0 position-relative z-1">
                <a href="<?= BASE_URL ?>/admin/genres" class="btn btn-light btn-sm rounded-pill text-warning fw-bold shadow-sm px-3" style="color: #d97706 !important;">Manage <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>
