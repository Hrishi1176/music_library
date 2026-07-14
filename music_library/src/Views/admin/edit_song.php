<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-warning text-dark p-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i> Edit Song Details</h5>
            </div>
            <div class="card-body p-4 p-md-5">
                
                <form method="POST" action="<?= BASE_URL ?>/admin/songs/edit/<?= $song['song_id'] ?>">
                    <div class="row g-3">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold text-muted">Song Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control form-control-lg bg-light" required value="<?= htmlspecialchars($song['title']) ?>">
                        </div>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Artist <span class="text-danger">*</span></label>
                            <select name="artist_id" class="form-select form-select-lg bg-light" required>
                                <option value="">-- Select Artist --</option>
                                <?php foreach ($artists as $art): ?>
                                    <option value="<?= $art['artist_id'] ?>" <?= $art['artist_id'] == $song['artist_id'] ? 'selected' : '' ?>><?= htmlspecialchars($art['artist_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Genre <span class="text-danger">*</span></label>
                            <select name="genre_id" class="form-select form-select-lg bg-light" required>
                                <option value="">-- Select Genre --</option>
                                <?php foreach ($genres as $gen): ?>
                                    <option value="<?= $gen['genre_id'] ?>" <?= $gen['genre_id'] == $song['genre_id'] ? 'selected' : '' ?>><?= htmlspecialchars($gen['genre_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Album (Optional)</label>
                            <select name="album_id" class="form-select form-select-lg bg-light">
                                <option value="0">-- Single / No Album --</option>
                                <?php foreach ($albums as $alb): ?>
                                    <option value="<?= $alb['album_id'] ?>" <?= $alb['album_id'] == $song['album_id'] ? 'selected' : '' ?>><?= htmlspecialchars($alb['title']) ?> (<?= htmlspecialchars($alb['artist_name']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Release Year</label>
                            <input type="number" name="release_year" class="form-control form-control-lg bg-light" min="1900" max="<?= date('Y') ?>" value="<?= htmlspecialchars($song['release_year']) ?>">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/admin/songs" class="btn btn-outline-secondary btn-lg px-4">Cancel</a>
                        <button type="submit" class="btn btn-warning btn-lg px-5 shadow-sm fw-bold"><i class="bi bi-save"></i> Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
