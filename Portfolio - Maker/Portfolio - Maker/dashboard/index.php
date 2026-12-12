<?php
$active_page = 'dashboard';
require_once '../includes/auth_guard.php';
require_once '../db.php';

$user_id = $_SESSION['user_id'];

// Get counts
$projectsCount = 0;
$stmt = $conn->prepare("SELECT COUNT(*) as c FROM projects WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$projectsCount = $row['c'];
$stmt->close();

$messagesCount = 0;
$stmt = $conn->prepare("SELECT COUNT(*) as c FROM messages WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$messagesCount = $row['c'];
$stmt->close();

$skillsCount = 0;
$stmt = $conn->prepare("SELECT COUNT(*) as c FROM skills WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$skillsCount = $row['c'];
$stmt->close();

// Fetch settings for completion status
$stmt = $conn->prepare("SELECT * FROM portfolio_settings WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$settings = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Calculate portfolio completion
$completion = 0;
$total_fields = 7;
if (!empty($settings['full_name'])) $completion++;
if (!empty($settings['tagline'])) $completion++;
if (!empty($settings['bio'])) $completion++;
if (!empty($settings['profile_image'])) $completion++;
if ($projectsCount > 0) $completion++;
if ($skillsCount > 0) $completion++;
if (!empty($settings['github_url']) || !empty($settings['linkedin_url'])) $completion++;
$completion_pct = round(($completion / $total_fields) * 100);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include '../includes/header.php'; ?>
    <link rel="stylesheet" href="../assets/style.css">
    <title>Dashboard — PortfolioForge</title>
</head>
<body>
    <div class="admin-layout">
        <?php include '../includes/dashboard_nav.php'; ?>

        <div class="admin-main">
            <div class="admin-content">
                <div class="mb-4">
                    <h2 class="text-white">Welcome, <span class="text-accent"><?= htmlspecialchars($_SESSION['username']) ?></span>! 👋</h2>
                    <p class="text-light">Here's an overview of your portfolio.</p>
                </div>

                <!-- Completion Bar -->
                <div class="card glass-surface border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="text-white mb-0"><i class="bi bi-trophy me-2 text-accent"></i>Portfolio Completion</h6>
                            <span class="badge bg-accent-soft text-accent"><?= $completion_pct ?>%</span>
                        </div>
                        <div class="progress" style="height: 8px; background: #222;">
                            <div class="progress-bar" role="progressbar" style="width: <?= $completion_pct ?>%; background: linear-gradient(90deg, var(--color-accent), #ff9a44);" aria-valuenow="<?= $completion_pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <?php if ($completion_pct < 100): ?>
                            <small class="text-muted mt-2 d-block">Complete your profile, add projects & skills to reach 100%!</small>
                        <?php else: ?>
                            <small class="text-accent mt-2 d-block"><i class="bi bi-check-circle me-1"></i>Your portfolio is fully set up!</small>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Stat Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card glass-surface admin-stat-card border-0 h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stat-icon-box">
                                        <i class="bi bi-folder-fill"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-0 small">Projects</p>
                                        <h3 class="text-white fw-bold mb-0"><?= $projectsCount ?></h3>
                                    </div>
                                </div>
                                <a href="projects.php" class="btn btn-sm btn-outline-accent mt-3 w-100">Manage Projects</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card glass-surface admin-stat-card border-0 h-100" style="--stat-color: #00b4d8;">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stat-icon-box" style="background: rgba(0,180,216,0.1); color: #00b4d8;">
                                        <i class="bi bi-lightning-fill"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-0 small">Skills</p>
                                        <h3 class="text-white fw-bold mb-0"><?= $skillsCount ?></h3>
                                    </div>
                                </div>
                                <a href="skills.php" class="btn btn-sm btn-outline-accent mt-3 w-100">Manage Skills</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card glass-surface admin-stat-card border-0 h-100" style="--stat-color: #52b788;">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stat-icon-box" style="background: rgba(82,183,136,0.1); color: #52b788;">
                                        <i class="bi bi-envelope-fill"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-0 small">Messages</p>
                                        <h3 class="text-white fw-bold mb-0"><?= $messagesCount ?></h3>
                                    </div>
                                </div>
                                <a href="messages.php" class="btn btn-sm btn-outline-accent mt-3 w-100">View Messages</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card glass-surface border-0">
                    <div class="card-body p-4">
                        <h6 class="text-white mb-3"><i class="bi bi-lightning-charge me-2 text-accent"></i>Quick Actions</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="profile.php" class="btn btn-sm btn-outline-light"><i class="bi bi-pencil me-1"></i> Edit Profile</a>
                            <a href="projects.php" class="btn btn-sm btn-outline-light"><i class="bi bi-plus-lg me-1"></i> Add Project</a>
                            <a href="skills.php" class="btn btn-sm btn-outline-light"><i class="bi bi-plus-lg me-1"></i> Add Skill</a>
                            <a href="theme.php" class="btn btn-sm btn-outline-light"><i class="bi bi-palette me-1"></i> Customize Theme</a>
                            <a href="/Portfolio%20-%20Maker/p/<?= htmlspecialchars($_SESSION['username']) ?>" target="_blank" class="btn btn-sm btn-primary"><i class="bi bi-eye me-1"></i> View Portfolio</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
