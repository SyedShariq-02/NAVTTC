<?php
$active_page = 'profile';
require_once '../includes/auth_guard.php';
require_once '../db.php';
$user_id = $_SESSION['user_id'];
$msg = ''; $msgType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    function ensure_protocol($url) {
        if (empty($url)) return '';
        if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
            $url = "https://" . $url;
        }
        return $url;
    }

    $fn = trim($_POST['full_name'] ?? '');
    $tg = trim($_POST['tagline'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $edu = trim($_POST['education'] ?? '');
    $roles = trim($_POST['roles'] ?? '');
    $gh = ensure_protocol(trim($_POST['github_url'] ?? ''));
    $li = ensure_protocol(trim($_POST['linkedin_url'] ?? ''));
    $tw = ensure_protocol(trim($_POST['twitter_url'] ?? ''));
    $ws = ensure_protocol(trim($_POST['website_url'] ?? ''));
    $pic_sql = ""; $cv_sql = "";
    $udir = '../uploads/' . $_SESSION['username'];
    if (!is_dir($udir)) mkdir($udir, 0755, true);

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp','gif'])) {
            $n = 'profile_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], "$udir/$n")) {
                $pp = 'uploads/' . $_SESSION['username'] . '/' . $n;
                $pic_sql = ", profile_image = '" . $conn->real_escape_string($pp) . "'";
            }
        }
    }
    if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['cv_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['pdf','doc','docx'])) {
            $n = 'cv.' . $ext;
            if (move_uploaded_file($_FILES['cv_file']['tmp_name'], "$udir/$n")) {
                $cv_sql = ", cv_filename = '" . $conn->real_escape_string($n) . "'";
            }
        }
    }

    $stmt = $conn->prepare("UPDATE portfolio_settings SET full_name=?, tagline=?, bio=?, education=?, roles=?, github_url=?, linkedin_url=?, twitter_url=?, website_url=? $pic_sql $cv_sql WHERE user_id=?");
    $stmt->bind_param("sssssssssi", $fn,$tg,$bio,$edu,$roles,$gh,$li,$tw,$ws,$user_id);
    if ($stmt->execute()) { $msg="Profile updated!"; $msgType="success"; }
    else { $msg="Error updating."; $msgType="danger"; }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM portfolio_settings WHERE user_id=?");
$stmt->bind_param("i", $user_id); $stmt->execute();
$s = $stmt->get_result()->fetch_assoc(); $stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include '../includes/header.php'; ?>
    <link rel="stylesheet" href="../assets/style.css?v=1.1">
    <title>Profile — PortfolioForge</title>
</head>
<body>
<div class="admin-layout">
    <?php include '../includes/dashboard_nav.php'; ?>
    <div class="admin-main"><div class="admin-content">
        <h2 class="text-white mb-1">Edit Profile</h2>
        <p class="text-muted mb-4">Update your portfolio information</p>
        <?php if($msg): ?><div class="alert alert-<?=$msgType?> py-2"><?=htmlspecialchars($msg)?></div><?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="card glass-surface border-0 mb-4"><div class="card-body p-4">
                <h6 class="text-white mb-3"><i class="bi bi-person-lines-fill me-2 text-accent"></i>Personal Information</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?=htmlspecialchars($s['full_name']??'')?>" required></div>
                    <div class="col-md-6"><label class="form-label">Tagline</label>
                        <input type="text" name="tagline" class="form-control" value="<?=htmlspecialchars($s['tagline']??'')?>" placeholder="e.g., AI Engineer"></div>
                    <div class="col-md-6"><label class="form-label">Typewriter Roles <small class="text-muted">(comma separated)</small></label>
                        <input type="text" name="roles" class="form-control" value="<?=htmlspecialchars($s['roles']??'')?>" placeholder="AI Engineer, Data Scientist"></div>
                    <div class="col-md-6"><label class="form-label">Education</label>
                        <input type="text" name="education" class="form-control" value="<?=htmlspecialchars($s['education']??'')?>"></div>
                    <div class="col-12"><label class="form-label">About Me / Bio</label>
                        <textarea name="bio" class="form-control" rows="4"><?=htmlspecialchars($s['bio']??'')?></textarea></div>
                </div>
            </div></div>
            <div class="card glass-surface border-0 mb-4"><div class="card-body p-4">
                <h6 class="text-white mb-3"><i class="bi bi-image me-2 text-accent"></i>Profile Picture & CV</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Profile Picture</label>
                        <?php if(!empty($s['profile_image'])): ?><div class="mb-2"><img src="../<?=htmlspecialchars($s['profile_image'])?>" class="rounded-circle" style="width:80px;height:80px;object-fit:cover;border:2px solid var(--color-accent);"></div><?php endif; ?>
                        <input type="file" name="profile_image" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif">
                        <small class="text-muted">Leave empty to keep current</small></div>
                    <div class="col-md-6"><label class="form-label">CV / Resume</label>
                        <?php if(!empty($s['cv_filename'])): ?><div class="mb-2"><a href="../uploads/<?=htmlspecialchars($_SESSION['username'])?>/<?=htmlspecialchars($s['cv_filename'])?>" target="_blank" class="text-accent"><i class="bi bi-file-earmark-pdf me-1"></i><?=htmlspecialchars($s['cv_filename'])?></a></div><?php endif; ?>
                        <input type="file" name="cv_file" class="form-control" accept=".pdf,.doc,.docx">
                        <small class="text-muted">PDF, DOC, or DOCX</small></div>
                </div>
            </div></div>
            <div class="card glass-surface border-0 mb-4"><div class="card-body p-4">
                <h6 class="text-white mb-3"><i class="bi bi-link-45deg me-2 text-accent"></i>Social Links</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label"><i class="bi bi-github me-1"></i>GitHub</label>
                        <input type="text" name="github_url" class="form-control" value="<?=htmlspecialchars($s['github_url']??'')?>" placeholder="https://github.com/username"></div>
                    <div class="col-md-6"><label class="form-label"><i class="bi bi-linkedin me-1"></i>LinkedIn</label>
                        <input type="text" name="linkedin_url" class="form-control" value="<?=htmlspecialchars($s['linkedin_url']??'')?>" placeholder="linkedin.com/in/username"></div>
                    <div class="col-md-6"><label class="form-label"><i class="bi bi-twitter me-1"></i>Twitter</label>
                        <input type="text" name="twitter_url" class="form-control" value="<?=htmlspecialchars($s['twitter_url']??'')?>" placeholder="twitter.com/username"></div>
                    <div class="col-md-6"><label class="form-label"><i class="bi bi-globe me-1"></i>Website</label>
                        <input type="text" name="website_url" class="form-control" value="<?=htmlspecialchars($s['website_url']??'')?>" placeholder="yourwebsite.com"></div>
                </div>
            </div></div>
            <button type="submit" class="btn btn-primary px-5 py-2"><i class="bi bi-check-lg me-2"></i>Save Changes</button>
        </form>
    </div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
