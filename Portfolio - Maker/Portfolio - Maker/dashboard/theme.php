<?php
$active_page = 'theme';
require_once '../includes/auth_guard.php';
require_once '../db.php';
$user_id = $_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $primary = trim($_POST['primary_color'] ?? '#FF6B35');
    $secondary = trim($_POST['secondary_color'] ?? '#FF8C55');
    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $primary)) $primary = '#FF6B35';
    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $secondary)) $secondary = '#FF8C55';
    $stmt = $conn->prepare("UPDATE portfolio_settings SET primary_color=?, secondary_color=? WHERE user_id=?");
    $stmt->bind_param("ssi", $primary, $secondary, $user_id);
    if ($stmt->execute()) $msg = "Theme saved!";
    $stmt->close();
}

$stmt = $conn->prepare("SELECT primary_color, secondary_color FROM portfolio_settings WHERE user_id=?");
$stmt->bind_param("i", $user_id); $stmt->execute();
$s = $stmt->get_result()->fetch_assoc(); $stmt->close();
$pc = $s['primary_color'] ?? '#FF6B35';
$sc = $s['secondary_color'] ?? '#FF8C55';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include '../includes/header.php'; ?>
    <link rel="stylesheet" href="../assets/style.css">
    <title>Theme — PortfolioForge</title>
</head>
<body>
<div class="admin-layout">
    <?php include '../includes/dashboard_nav.php'; ?>
    <div class="admin-main"><div class="admin-content">
        <h2 class="text-white mb-1">🎨 Theme Customizer</h2>
        <p class="text-muted mb-4">Choose your portfolio accent colors</p>
        <?php if($msg): ?><div class="alert alert-success py-2"><i class="bi bi-check-circle me-1"></i> <?=$msg?></div><?php endif; ?>

        <div class="row">
            <div class="col-lg-6 mb-4">
                <form method="POST" id="themeForm">
                    <!-- Presets -->
                    <div class="card glass-surface border-0 mb-4"><div class="card-body p-4">
                        <h6 class="text-white mb-3">Quick Presets</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn preset-btn" data-p="#FF6B35" data-s="#FF8C55" style="background:linear-gradient(135deg,#FF6B35,#FF8C55);">🔥 Ember</button>
                            <button type="button" class="btn preset-btn" data-p="#0077B6" data-s="#00B4D8" style="background:linear-gradient(135deg,#0077B6,#00B4D8);">🌊 Ocean</button>
                            <button type="button" class="btn preset-btn" data-p="#7B2FBE" data-s="#9D4EDD" style="background:linear-gradient(135deg,#7B2FBE,#9D4EDD);">💜 Violet</button>
                            <button type="button" class="btn preset-btn" data-p="#2D6A4F" data-s="#52B788" style="background:linear-gradient(135deg,#2D6A4F,#52B788);">🌿 Forest</button>
                            <button type="button" class="btn preset-btn" data-p="#E94560" data-s="#FF6B8A" style="background:linear-gradient(135deg,#E94560,#FF6B8A);">🖤 Midnight</button>
                            <button type="button" class="btn preset-btn" data-p="#E63946" data-s="#FF6B9D" style="background:linear-gradient(135deg,#E63946,#FF6B9D);">🌸 Rose</button>
                            <button type="button" class="btn preset-btn" data-p="#334155" data-s="#64748B" style="background:linear-gradient(135deg,#334155,#64748B);">🌙 Slate</button>
                        </div>
                    </div></div>

                    <!-- Custom Colors -->
                    <div class="card glass-surface border-0 mb-4"><div class="card-body p-4">
                        <h6 class="text-white mb-3">— or pick your own —</h6>
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label">Primary Color</label>
                                <div class="d-flex gap-2 align-items-center">
                                    <input type="color" id="primaryWheel" value="<?=$pc?>" class="form-control form-control-color" style="width:50px;height:40px;">
                                    <input type="text" id="primaryHex" name="primary_color" class="form-control" value="<?=$pc?>" maxlength="7" pattern="#[0-9A-Fa-f]{6}">
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Secondary Color</label>
                                <div class="d-flex gap-2 align-items-center">
                                    <input type="color" id="secondaryWheel" value="<?=$sc?>" class="form-control form-control-color" style="width:50px;height:40px;">
                                    <input type="text" id="secondaryHex" name="secondary_color" class="form-control" value="<?=$sc?>" maxlength="7" pattern="#[0-9A-Fa-f]{6}">
                                </div>
                            </div>
                        </div>
                    </div></div>

                    <button type="submit" class="btn btn-primary px-5 py-2"><i class="bi bi-check-lg me-2"></i>Save Theme</button>
                </form>
            </div>

            <!-- Live Preview -->
            <div class="col-lg-6">
                <div class="card glass-surface border-0 sticky-top" style="top:100px;">
                    <div class="card-body p-4">
                        <h6 class="text-white mb-3">Live Preview</h6>
                        <div id="livePreview">
                            <!-- Navbar Preview -->
                            <div class="preview-navbar" id="prevNav">
                                <span class="fw-bold" id="prevBrand" style="color:<?=$pc?>;">AR.</span>
                                <div class="d-flex gap-2">
                                    <span class="small text-light">Home</span>
                                    <span class="small" id="prevActive" style="color:<?=$pc?>;">About</span>
                                    <span class="small text-light">Projects</span>
                                </div>
                            </div>
                            <!-- Button Preview -->
                            <div class="mt-3 d-flex gap-2 flex-wrap">
                                <button class="btn btn-sm" id="prevBtnFill" style="background:<?=$pc?>;color:#fff;">Hire Me</button>
                                <button class="btn btn-sm" id="prevBtnOutline" style="border:2px solid <?=$pc?>;color:<?=$pc?>;background:transparent;">Download CV</button>
                            </div>
                            <!-- Card Preview -->
                            <div class="preview-card mt-3" id="prevCard">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div id="prevIcon" style="width:35px;height:35px;border-radius:8px;background:<?=$pc?>20;color:<?=$pc?>;display:flex;align-items:center;justify-content:center;"><i class="bi bi-cpu"></i></div>
                                    <strong class="text-white small">AI Model Dev</strong>
                                </div>
                                <div class="small text-muted">Building custom models for various applications.</div>
                                <div class="mt-2" style="height:3px;border-radius:2px;background:<?=$pc?>;width:60%;"></div>
                            </div>
                            <!-- Skill Ring Preview -->
                            <div class="mt-3 d-flex gap-3">
                                <div class="text-center">
                                    <svg viewBox="0 0 36 36" style="width:60px;height:60px;">
                                        <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#222" stroke-width="3.8"/>
                                        <path id="prevRing" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="<?=$pc?>" stroke-width="3" stroke-dasharray="85, 100" stroke-linecap="round" style="transform:rotate(-90deg);transform-origin:center;"/>
                                        <text x="18" y="20.35" fill="#fff" font-size="0.45em" text-anchor="middle" font-weight="600">85%</text>
                                    </svg>
                                    <div class="small text-muted mt-1">Python</div>
                                </div>
                                <div class="text-center">
                                    <svg viewBox="0 0 36 36" style="width:60px;height:60px;">
                                        <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#222" stroke-width="3.8"/>
                                        <path id="prevRing2" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="<?=$sc?>" stroke-width="3" stroke-dasharray="70, 100" stroke-linecap="round" style="transform:rotate(-90deg);transform-origin:center;"/>
                                        <text x="18" y="20.35" fill="#fff" font-size="0.45em" text-anchor="middle" font-weight="600">70%</text>
                                    </svg>
                                    <div class="small text-muted mt-1">React</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/theme-picker.js"></script>
</body></html>
