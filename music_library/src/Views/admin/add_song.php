<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-primary text-white p-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-cloud-upload me-2"></i> Add New Song</h5>
            </div>
            <div class="card-body p-4 p-md-5">
                
                <?php if(!empty($error)): ?>
                    <div class="alert alert-danger border-0 rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <form method="POST" action="<?= BASE_URL ?>/admin/songs/add" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold text-muted">Song Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control form-control-lg bg-light" required>
                        </div>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Artist <span class="text-danger">*</span></label>
                            <select name="artist_id" class="form-select form-select-lg bg-light" required>
                                <option value="">-- Select Artist --</option>
                                <?php foreach ($artists as $art): ?>
                                    <option value="<?= $art['artist_id'] ?>"><?= htmlspecialchars($art['artist_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Genre <span class="text-danger">*</span></label>
                            <select name="genre_id" class="form-select form-select-lg bg-light" required>
                                <option value="">-- Select Genre --</option>
                                <?php foreach ($genres as $gen): ?>
                                    <option value="<?= $gen['genre_id'] ?>"><?= htmlspecialchars($gen['genre_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Album (Optional)</label>
                            <select name="album_id" class="form-select form-select-lg bg-light">
                                <option value="0">-- Single / No Album --</option>
                                <?php foreach ($albums as $alb): ?>
                                    <option value="<?= $alb['album_id'] ?>"><?= htmlspecialchars($alb['title']) ?> (<?= htmlspecialchars($alb['artist_name']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Release Year</label>
                            <input type="number" name="release_year" class="form-control form-control-lg bg-light" min="1900" max="<?= date('Y') ?>" value="<?= date('Y') ?>">
                        </div>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold text-muted">Cover Image (Optional)</label>
                            <input type="file" name="cover_image" class="form-control form-control-lg bg-light" accept="image/*">
                        </div>
                    </div>
                    
                    <div class="mb-5 mt-3 border p-4 rounded bg-light">
                        <label class="form-label fw-bold text-dark fs-5 mb-3"><i class="bi bi-file-earmark-music"></i> MP3 File <span class="text-danger">*</span></label>
                        <input type="file" name="song_file" class="form-control form-control-lg" accept="audio/mpeg, audio/mp3" required>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>/admin/songs" class="btn btn-outline-secondary btn-lg px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary btn-lg px-5 shadow-sm"><i class="bi bi-upload"></i> Upload Song</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
