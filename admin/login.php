<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if (password_verify($password, ADMIN_PASSWORD_HASH)) {
        $_SESSION['admin_logged'] = true;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="background: var(--green-800); min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div style="background: white; padding: 48px; border-radius: 16px; box-shadow: var(--shadow-xl); max-width: 400px; width: 100%; margin: 20px;">
        <div style="text-align: center; margin-bottom: 32px;">
            <img src="/images/logo.jpg" alt="Reid & McGlade" style="height: 64px; width: auto; border-radius: 8px; margin: 0 auto 16px;">
            <h1 style="font-size: 1.25rem; margin-bottom: 4px;">Reid &amp; McGlade</h1>
            <p style="color: var(--gray-500); font-size: 0.85rem; letter-spacing: 1px; text-transform: uppercase;">Admin Login</p>
        </div>
        
        <?php if (isset($error)): ?>
        <div class="alert alert-error">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            <?= $error ?>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter admin password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>
        
        <div style="text-align: center; margin-top: 24px;">
            <a href="/" style="color: var(--gray-500); font-size: 0.875rem;">← Back to website</a>
        </div>
    </div>
</body>
</html>
