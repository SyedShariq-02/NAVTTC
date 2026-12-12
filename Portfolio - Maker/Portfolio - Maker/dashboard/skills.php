<?php
$active_page = 'skills';
require_once '../includes/auth_guard.php';
require_once '../db.php';
$user_id = $_SESSION['user_id'];

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM skills WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute(); $stmt->close();
    header("Location: skills.php?msg=deleted"); exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['skill_name']);
    $pct = max(0, min(100, (int)$_POST['percentage']));
    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO skills (user_id, skill_name, percentage) VALUES (?,?,?)");
        $stmt->bind_param("isi", $user_id, $name, $pct);
        $stmt->execute(); $stmt->close();
        header("Location: skills.php?msg=added"); exit();
    }
}

$skills = [];
$stmt = $conn->prepare("SELECT * FROM skills WHERE user_id=? ORDER BY percentage DESC");
$stmt->bind_param("i", $user_id); $stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) $skills[] = $row;
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include '../includes/header.php'; ?>
    <link rel="stylesheet" href="../assets/style.css">
    <title>Skills — PortfolioForge</title>
</head>
<body>
<div class="admin-layout">
    <?php include '../includes/dashboard_nav.php'; ?>
    <div class="admin-main"><div class="admin-content">
        <h2 class="text-white mb-1">Manage Skills</h2>
        <p class="text-muted mb-4">Add skills that will show as circular progress rings on your portfolio</p>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success py-2"><i class="bi bi-check-circle me-1"></i> Action completed.</div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card glass-surface border-0">
                    <div class="card-header bg-transparent border-bottom border-secondary text-white fw-bold">
                        <i class="bi bi-plus-lg me-1"></i> Add Skill
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3"><label class="form-label">Skill Name</label>
                                <input type="text" class="form-control" name="skill_name" placeholder="e.g., Python" required></div>
                            <div class="mb-3"><label class="form-label">Proficiency (%)</label>
                                <input type="number" class="form-control" name="percentage" min="0" max="100" value="80" required>
                                <div class="form-text text-muted">0 = Beginner, 100 = Expert</div></div>
                            <button type="submit" class="btn btn-primary w-100">Add Skill</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card glass-surface border-0">
                    <div class="card-body">
                        <?php if(count($skills) > 0): ?>
                        <div class="row g-3">
                            <?php foreach($skills as $sk): ?>
                            <div class="col-md-4 col-6">
                                <div class="skill-card-admin text-center p-3">
                                    <div class="skill-ring mx-auto" style="width:90px;">
                                        <svg viewBox="0 0 36 36" class="circular-chart">
                                            <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                                            <path class="circle" stroke-dasharray="<?=$sk['percentage']?>, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                                            <text x="18" y="20.35" class="percentage"><?=$sk['percentage']?>%</text>
                                        </svg>
                                    </div>
                                    <div class="skill-name mt-2"><?=htmlspecialchars($sk['skill_name'])?></div>
                                    <a href="skills.php?delete=<?=$sk['id']?>" class="btn btn-sm btn-outline-danger mt-2" onclick="return confirm('Delete this skill?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                            <p class="text-center text-muted py-5">No skills yet. Add your first skill!</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
