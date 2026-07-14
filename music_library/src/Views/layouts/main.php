<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Library</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg sticky-top navbar-glass mb-5 py-3">
  <div class="container">
    <a class="navbar-brand text-gradient" href="<?= BASE_URL ?>/"><i class="bi bi-soundwave"></i> Music Library</a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto ps-lg-4">
        <li class="nav-item">
            <a class="nav-link fw-medium" href="<?= BASE_URL ?>/">Home</a>
        </li>
      </ul>
      <ul class="navbar-nav align-items-center">
        <!-- Dark Mode Toggle -->
        <li class="nav-item me-3">
            <button class="btn btn-outline-light btn-sm rounded-circle" id="darkModeToggle" title="Toggle Dark Mode">
                <i class="bi bi-moon-fill" id="darkModeIcon"></i>
            </button>
        </li>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <li class="nav-item">
                <a class="nav-link" href="<?= BASE_URL ?>/playlists"><i class="bi bi-music-note-list"></i> Playlists</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= BASE_URL ?>/favorites"><i class="bi bi-heart-fill"></i> Favorites</a>
            </li>
            <li class="nav-item dropdown ms-2">
                <a class="nav-link dropdown-toggle btn btn-primary text-white rounded-pill px-3 py-1 mt-1 mt-lg-0" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['name'] ?? 'Account'); ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/profile">Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/logout">Logout</a></li>
                </ul>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link" href="<?= BASE_URL ?>/login">Login</a>
            </li>
            <li class="nav-item">
                <a class="btn btn-primary rounded-pill px-3 ms-2 mt-2 mt-lg-0" href="<?= BASE_URL ?>/register">Register</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container flex-grow-1">
    <?= $content ?>
</div>

<footer class="text-center py-5 mt-5 mt-auto border-top" style="border-color: var(--border-color) !important;">
    <div class="container">
        <p class="mb-0 text-muted fw-medium">&copy; <?= date('Y'); ?> Music Library. All rights reserved.</p>
        <div class="mt-3 small">
            <a href="<?= BASE_URL ?>/admin/login" class="text-decoration-none text-muted opacity-50 hover-opacity-100 transition-all">Admin Login</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
<script>
// Dark Mode Toggle Logic using Cookie
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('darkModeToggle');
    const icon = document.getElementById('darkModeIcon');
    const htmlEl = document.documentElement;
    
    // Function to get cookie
    function getCookie(name) {
        let matches = document.cookie.match(new RegExp("(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"));
        return matches ? decodeURIComponent(matches[1]) : undefined;
    }
    
    // Function to set cookie
    function setCookie(name, value, days) {
        let expires = "";
        if (days) {
            let date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "")  + expires + "; path=/";
    }

    let currentTheme = getCookie('theme') || 'light';
    htmlEl.setAttribute('data-bs-theme', currentTheme);
    updateIcon(currentTheme);

    toggleBtn.addEventListener('click', () => {
        currentTheme = currentTheme === 'light' ? 'dark' : 'light';
        htmlEl.setAttribute('data-bs-theme', currentTheme);
        setCookie('theme', currentTheme, 365);
        updateIcon(currentTheme);
    });

    function updateIcon(theme) {
        if(theme === 'dark') {
            icon.classList.remove('bi-moon-fill');
            icon.classList.add('bi-sun-fill');
            icon.parentElement.classList.replace('btn-outline-dark', 'btn-outline-light');
        } else {
            icon.classList.remove('bi-sun-fill');
            icon.classList.add('bi-moon-fill');
            icon.parentElement.classList.replace('btn-outline-light', 'btn-outline-dark');
        }
    }
    
    // Audio Play Tracking
    const audios = document.querySelectorAll('.song-audio');
    audios.forEach(audio => {
        audio.addEventListener('play', function() {
            if(!this.dataset.tracked) {
                const songId = this.dataset.id;
                fetch('<?= BASE_URL ?>/play/' + songId, { method: 'POST' });
                this.dataset.tracked = 'true'; // only track once per page load
            }
        });
    });
});
</script>
</body>
</html>
