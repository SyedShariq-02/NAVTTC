<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $portfolio_user = trim($_POST['portfolio_user'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message) && !empty($portfolio_user)) {
        // Lookup user_id from username
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $portfolio_user);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $user_id = $user['id'];
            $stmt->close();

            $stmt2 = $conn->prepare("INSERT INTO messages (user_id, sender_name, sender_email, sender_phone, subject, message) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt2->bind_param("isssss", $user_id, $name, $email, $phone, $subject, $message);

            if ($stmt2->execute()) {
                header("Location: p/$portfolio_user?status=success#contact");
                exit();
            }
            $stmt2->close();
        } else {
            $stmt->close();
        }
    }
    // Error fallback
    header("Location: p/$portfolio_user?status=error#contact");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
