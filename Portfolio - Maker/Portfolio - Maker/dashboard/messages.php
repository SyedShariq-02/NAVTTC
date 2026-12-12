<?php
$active_page = 'messages';
require_once '../includes/auth_guard.php';
require_once '../db.php';
$user_id = $_SESSION['user_id'];

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM messages WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute(); $stmt->close();
    header("Location: messages.php?msg=deleted"); exit();
}

$messages = [];
$stmt = $conn->prepare("SELECT * FROM messages WHERE user_id=? ORDER BY sent_at DESC");
$stmt->bind_param("i", $user_id); $stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) $messages[] = $row;
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include '../includes/header.php'; ?>
    <link rel="stylesheet" href="../assets/style.css">
    <title>Messages — PortfolioForge</title>
</head>
<body>
<div class="admin-layout">
    <?php include '../includes/dashboard_nav.php'; ?>
    <div class="admin-main"><div class="admin-content">
        <h2 class="text-white mb-1">Contact Messages</h2>
        <p class="text-muted mb-4">Messages sent via your public portfolio contact form</p>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success py-2"><i class="bi bi-check-circle me-1"></i> Message deleted.</div>
        <?php endif; ?>

        <div class="card glass-surface border-0">
            <div class="card-body">
                <?php if(count($messages) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead><tr><th>Date</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Actions</th></tr></thead>
                        <tbody>
                        <?php foreach($messages as $m): ?>
                            <tr>
                                <td style="white-space:nowrap;"><?=date('M j, Y', strtotime($m['sent_at']))?></td>
                                <td class="text-white"><?=htmlspecialchars($m['sender_name'])?></td>
                                <td><a href="mailto:<?=htmlspecialchars($m['sender_email'])?>" class="text-accent"><?=htmlspecialchars($m['sender_email'])?></a></td>
                                <td><?=htmlspecialchars($m['subject']??'')?></td>
                                <td class="small" style="max-width:250px;"><?=nl2br(htmlspecialchars(substr($m['message'],0,100)))?><?=strlen($m['message'])>100?'...':''?></td>
                                <td><a href="messages.php?delete=<?=$m['id']?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-envelope-open text-muted" style="font-size:3rem;"></i>
                        <p class="text-muted mt-3">No messages yet. Share your portfolio to get started!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
