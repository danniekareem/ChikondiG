<nav class="navbar navbar-expand-lg navbar-light bg-info">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">ChikondiG Dashboard</span>
        <div class="d-flex">
            <span class="me-3">Logged in as: <?= $_SESSION['user']['email'] ?? 'Guest' ?></span>
            <a href="<?= ROOT ?>/auth/logout" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>