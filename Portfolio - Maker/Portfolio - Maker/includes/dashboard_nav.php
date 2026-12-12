<?php
// Dashboard Sidebar Navigation Component
// Usage: include this file in every dashboard page
// Set $active_page before including (e.g., $active_page = 'dashboard')
$active_page = $active_page ?? '';
$base = '/Portfolio%20-%20Maker';
?>
<!-- Sidebar -->
<div class="admin-sidebar" id="sidebar">
    <div class="admin-sidebar-header">
        <a href="<?= $base ?>/" class="text-decoration-none">
            <h4 class="text-white fw-bold mb-0"><span class="text-accent">Portfolio</span>Forge</h4>
        </a>
    </div>
    <ul class="nav flex-column admin-nav">
        <li class="nav-item">
            <a class="nav-link <?= $active_page === 'dashboard' ? 'active' : '' ?>" href="<?= $base ?>/dashboard/">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $active_page === 'profile' ? 'active' : '' ?>" href="<?= $base ?>/dashboard/profile.php">
                <i class="bi bi-person-fill"></i> Profile
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $active_page === 'projects' ? 'active' : '' ?>" href="<?= $base ?>/dashboard/projects.php">
                <i class="bi bi-folder-fill"></i> Projects
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $active_page === 'skills' ? 'active' : '' ?>" href="<?= $base ?>/dashboard/skills.php">
                <i class="bi bi-lightning-fill"></i> Skills
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $active_page === 'theme' ? 'active' : '' ?>" href="<?= $base ?>/dashboard/theme.php">
                <i class="bi bi-palette-fill"></i> Theme
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $active_page === 'messages' ? 'active' : '' ?>" href="<?= $base ?>/dashboard/messages.php">
                <i class="bi bi-envelope-fill"></i> Messages
            </a>
        </li>
        <li class="nav-item mt-3">
            <a class="nav-link text-danger" href="<?= $base ?>/logout.php">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </li>
    </ul>
</div>

<!-- Mobile Sidebar Backdrop -->
<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    sidebar.classList.toggle('show');
    backdrop.classList.toggle('show');
}
</script>

<!-- Top Bar -->
<div class="admin-topbar">
    <div class="d-flex align-items-center justify-content-between w-100">
        <button class="btn btn-sm d-lg-none sidebar-toggle" onclick="toggleSidebar()">
            <i class="bi bi-list text-white fs-4"></i>
        </button>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <!-- User info removed -->
        </div>
    </div>
</div>
