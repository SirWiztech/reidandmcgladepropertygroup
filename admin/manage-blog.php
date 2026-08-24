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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blog - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <div class="admin-layout">
        <?php require_once 'includes/sidebar.php'; ?>

        <main class="admin-content">
            <div class="admin-page-header">
                <a href="index.php" class="admin-back-link"><i class='bx bx-arrow-back'></i> Back to Dashboard</a>
                <h1><i class='bx bx-news'></i> Blog Posts <span class="admin-count-badge"><?= count($posts) ?></span></h1>
                <p>Manage your news articles and property guides.</p>
            </div>

            <?php if (empty($posts)): ?>
            <div class="admin-card admin-empty-state">
                <i class='bx bx-news'></i>
                <h3>No blog posts yet</h3>
                <p>Create your first blog post to share news and guides with visitors.</p>
            </div>
            <?php else: ?>
            <div class="admin-card">
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Slug</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($posts as $post): ?>
                            <tr>
                                <td><?= htmlspecialchars($post['date'] ?? '') ?></td>
                                <td><strong><?= htmlspecialchars($post['title']) ?></strong></td>
                                <td><span class="badge badge-sale"><?= htmlspecialchars($post['category'] ?? 'General') ?></span></td>
                                <td><code style="background: var(--gray-100); padding: 2px 8px; border-radius: 4px; font-size: 0.85rem;"><?= htmlspecialchars($post['slug']) ?></code></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
