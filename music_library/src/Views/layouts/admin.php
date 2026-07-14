<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Music Library</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg sticky-top navbar-glass mb-5 py-3">
  <div class="container-fluid px-4">
    <a class="navbar-brand text-gradient" href="<?= BASE_URL ?>/admin"><i class="bi bi-shield-lock-fill"></i> Admin Portal</a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav me-auto ps-lg-4">
        <li class="nav-item">
            <a class="nav-link fw-medium" href="<?= BASE_URL ?>/admin">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/admin/artists">Artists</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/admin/albums">Albums</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/admin/genres">Genres</a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="musicDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Songs
            </a>
            <ul class="dropdown-menu shadow" aria-labelledby="musicDropdown">
                <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/songs/add">Add Song</a></li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/songs">Manage Songs</a></li>
            </ul>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/admin/users">Users</a>
        </li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link text-white" href="<?= BASE_URL ?>/" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View Site</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-danger" href="<?= BASE_URL ?>/logout">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container flex-grow-1">
    <?= $content ?>
</div>

<footer class="text-center py-4 mt-5 mt-auto border-top" style="border-color: var(--border-color) !important;">
    <div class="container">
        <p class="mb-0 text-muted fw-medium">&copy; <?= date('Y'); ?> Music Library Admin. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
</body>
</html>
