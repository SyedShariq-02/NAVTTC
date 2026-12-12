<?php
$active_page = 'projects';
require_once '../includes/auth_guard.php';
require_once '../db.php';
$user_id = $_SESSION['user_id'];

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM projects WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute(); $stmt->close();
    header("Location: projects.php?msg=deleted"); exit();
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $desc = trim($_POST['description']);
    $tech = trim($_POST['tech_used']);
    $thumb = trim($_POST['thumbnail']);
    $live = trim($_POST['live_url']);
    $gh = trim($_POST['github_url']);

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE projects SET title=?,category=?,description=?,tech_used=?,thumbnail=?,live_url=?,github_url=? WHERE id=? AND user_id=?");
        $stmt->bind_param("sssssssii",$title,$category,$desc,$tech,$thumb,$live,$gh,$id,$user_id);
        $stmt->execute(); $stmt->close();
        header("Location: projects.php?msg=updated"); exit();
    } else {
        $stmt = $conn->prepare("INSERT INTO projects (user_id,title,category,description,tech_used,thumbnail,live_url,github_url) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param("isssssss",$user_id,$title,$category,$desc,$tech,$thumb,$live,$gh);
        $stmt->execute(); $stmt->close();
        header("Location: projects.php?msg=added"); exit();
    }
}

// Fetch for edit
$editP = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM projects WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $editP = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Fetch all
$projects = [];
$stmt = $conn->prepare("SELECT * FROM projects WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id); $stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) $projects[] = $row;
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include '../includes/header.php'; ?>
    <link rel="stylesheet" href="../assets/style.css">
    <title>Projects — PortfolioForge</title>
</head>
<body>
<div class="admin-layout">
    <?php include '../includes/dashboard_nav.php'; ?>
    <div class="admin-main"><div class="admin-content">
        <h2 class="text-white mb-1">Manage Projects</h2>
        <p class="text-muted mb-4">Add, edit, and delete your portfolio projects</p>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success py-2"><i class="bi bi-check-circle me-1"></i> Action completed.</div>
        <?php endif; ?>

        <div class="row mt-3">
            <div class="col-lg-4 mb-4">
                <div class="card glass-surface border-0">
                    <div class="card-header bg-transparent border-bottom border-secondary text-white fw-bold">
                        <?= $editP ? '<i class="bi bi-pencil me-1"></i> Edit Project' : '<i class="bi bi-plus-lg me-1"></i> Add Project' ?>
                    </div>
                    <div class="card-body">
                        <form action="projects.php" method="POST">
                            <?php if($editP): ?><input type="hidden" name="id" value="<?=$editP['id']?>"><?php endif; ?>
                            <div class="mb-3"><label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" required value="<?=$editP?htmlspecialchars($editP['title']):''?>"></div>
                            <div class="mb-3"><label class="form-label">Category</label>
                                <input type="text" class="form-control" name="category" required value="<?=$editP?htmlspecialchars($editP['category']):''?>" placeholder="e.g., Machine Learning"></div>
                            <div class="mb-3"><label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3" required><?=$editP?htmlspecialchars($editP['description']):''?></textarea></div>
                            <div class="mb-3"><label class="form-label">Tech Used</label>
                                <input type="text" class="form-control" name="tech_used" value="<?=$editP?htmlspecialchars($editP['tech_used']):''?>" placeholder="Python, TensorFlow"></div>
                            <div class="mb-3"><label class="form-label">Thumbnail URL</label>
                                <input type="text" class="form-control" name="thumbnail" value="<?=$editP?htmlspecialchars($editP['thumbnail']):''?>"></div>
                            <div class="mb-3"><label class="form-label">GitHub URL</label>
                                <input type="url" class="form-control" name="github_url" value="<?=$editP?htmlspecialchars($editP['github_url']??''):''?>"></div>
                            <div class="mb-3"><label class="form-label">Live Demo URL</label>
                                <input type="url" class="form-control" name="live_url" value="<?=$editP?htmlspecialchars($editP['live_url']??''):''?>"></div>
                            <button type="submit" class="btn <?=$editP?'btn-success':'btn-primary'?> w-100"><?=$editP?'Update':'Add'?> Project</button>
                            <?php if($editP): ?><a href="projects.php" class="btn btn-secondary w-100 mt-2">Cancel</a><?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card glass-surface border-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover align-middle mb-0">
                                <thead><tr><th>Title</th><th>Category</th><th>Tech</th><th>Actions</th></tr></thead>
                                <tbody>
                                <?php if(count($projects)>0): foreach($projects as $p): ?>
                                    <tr>
                                        <td class="text-white"><?=htmlspecialchars($p['title'])?></td>
                                        <td><span class="badge bg-accent-soft text-accent"><?=htmlspecialchars($p['category'])?></span></td>
                                        <td class="text-muted small"><?=htmlspecialchars($p['tech_used'])?></td>
                                        <td>
                                            <a href="projects.php?edit=<?=$p['id']?>" class="btn btn-sm btn-outline-light me-1"><i class="bi bi-pencil"></i></a>
                                            <a href="projects.php?delete=<?=$p['id']?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this project?')"><i class="bi bi-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-5">No projects yet. Add your first project!</td></tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
