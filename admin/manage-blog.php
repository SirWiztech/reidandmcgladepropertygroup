<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit;
}

$posts = getBlogPosts();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Blog - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="admin">
    <div class="container">
        <h1>Blog Posts (<?= count($posts) ?>)</h1>
        <a href="index.php">&larr; Back to Dashboard</a>
        <table>
            <tr><th>Date</th><th>Title</th><th>Category</th><th>Slug</th></tr>
            <?php foreach ($posts as $post): ?>
            <tr>
                <td><?= $post['date'] ?></td>
                <td><?= $post['title'] ?></td>
                <td><?= $post['category'] ?? '' ?></td>
                <td><?= $post['slug'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
