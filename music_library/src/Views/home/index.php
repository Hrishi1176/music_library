<div class="hero-section text-center">
    <div class="container hero-content">
        <h1 class="display-3 fw-bold mb-4">Discover Your Sound</h1>
        <p class="lead mb-5 opacity-75">Stream, play, and curate your ultimate music collection.</p>
        <form action="<?= BASE_URL ?>/search" method="GET" class="d-flex justify-content-center mx-auto" style="max-width: 600px;">
            <input class="form-control form-control-lg border-0 shadow-sm me-2 rounded-pill px-4" type="search" name="q" placeholder="Search artists, songs, albums..." aria-label="Search">
            <button class="btn btn-dark rounded-pill px-4 shadow-sm" type="submit">Search</button>
        </form>
    </div>
</div>

<h3 class="mb-4 fw-bold border-bottom pb-2">Recently Added</h3>
<div class="row mb-5 g-4">
    <?php foreach ($recentSongs as $s): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100 music-card shadow-sm border-0">
                <?php if ($s['cover_image']): ?>
                    <img src="<?= BASE_URL ?>/uploads/covers/<?= htmlspecialchars($s['cover_image']) ?>" class="card-img-top cover-img object-fit-cover" alt="Cover" style="height: 250px;">
                <?php else: ?>
                    <div class="card-img-top bg-secondary text-white d-flex align-items-center justify-content-center cover-img" style="height: 250px;"><i class="bi bi-music-note" style="font-size: 5rem;"></i></div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-truncate fw-bold mb-1" title="<?= htmlspecialchars($s['title']) ?>"><?= htmlspecialchars($s['title']) ?></h5>
                    <p class="card-text text-muted mb-3"><i class="bi bi-person-fill"></i> <?= htmlspecialchars($s['artist_name']) ?></p>
                    
                    <div class="mt-auto">
                        <audio controls class="w-100 mb-3 song-audio" controlsList="nodownload" data-id="<?= $s['song_id'] ?>">
                            <source src="<?= BASE_URL ?>/uploads/songs/<?= htmlspecialchars($s['song_file']) ?>" type="audio/mpeg">
                        </audio>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="<?= BASE_URL ?>/download/<?= $s['song_id'] ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3"><i class="bi bi-download"></i></a>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="<?= BASE_URL ?>/favorites/add/<?= $s['song_id'] ?>" class="text-danger text-decoration-none fs-4 heart-icon"><i class="bi bi-heart"></i></a>
                                
                                <div class="dropdown">
                                  <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"><i class="bi bi-list-task"></i></button>
                                  <ul class="dropdown-menu shadow">
                                    <?php if(empty($playlists)): ?>
                                        <li><span class="dropdown-item text-muted small">No playlists yet</span></li>
                                    <?php else: ?>
                                        <?php foreach($playlists as $pl): ?>
                                        <li>
                                            <form action="<?= BASE_URL ?>/playlists/add/<?= $s['song_id'] ?>" method="POST" class="m-0">
                                                <input type="hidden" name="playlist_id" value="<?= $pl['playlist_id'] ?>">
                                                <button type="submit" class="dropdown-item text-truncate" style="max-width:150px;"><?= htmlspecialchars($pl['name']) ?></button>
                                            </form>
                                        </li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-primary" href="<?= BASE_URL ?>/playlists">Manage Playlists</a></li>
                                  </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if(empty($recentSongs)): ?>
        <div class="col-12"><p class="text-center text-muted">No songs found.</p></div>
    <?php endif; ?>
</div>

<h3 class="mb-4 fw-bold border-bottom pb-2">Most Played</h3>
<div class="row g-4 mb-5">
    <?php foreach ($popularSongs as $s): ?>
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
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="text-muted small"><i class="bi bi-play-circle"></i> <?= $s['play_count'] ?></span>
                                <a href="<?= BASE_URL ?>/download/<?= $s['song_id'] ?>" class="text-primary text-decoration-none small"><i class="bi bi-download"></i> <?= $s['downloads'] ?></a>
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="<?= BASE_URL ?>/favorites/add/<?= $s['song_id'] ?>" class="text-danger text-decoration-none fs-5"><i class="bi bi-heart"></i></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
