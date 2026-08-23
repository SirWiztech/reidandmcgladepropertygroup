<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Simple session-based auth
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit;
}

$properties = readJson('properties.json');
$leads = file_exists(DATA_PATH . '/leads.csv') ? array_map('str_getcsv', file(DATA_PATH . '/leads.csv')) : [];
$blogPosts = getBlogPosts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div style="margin-bottom: 40px;">
                <h3 style="color: white; font-size: 1.25rem; margin-bottom: 4px;">Reid &amp; McGlade</h3>
                <span style="color: var(--green-300); font-size: 0.8rem;">Admin Panel</span>
            </div>
            <nav>
                <ul style="list-style: none;">
                    <li style="margin-bottom: 8px;"><a href="index.php" style="color: white; display: block; padding: 12px 16px; background: rgba(255,255,255,0.1); border-radius: 8px;">Dashboard</a></li>
                    <li style="margin-bottom: 8px;"><a href="add-property.php" style="color: var(--green-200); display: block; padding: 12px 16px;">Add Property</a></li>
                    <li style="margin-bottom: 8px;"><a href="manage-leads.php" style="color: var(--green-200); display: block; padding: 12px 16px;">View Leads</a></li>
                    <li style="margin-bottom: 8px;"><a href="manage-blog.php" style="color: var(--green-200); display: block; padding: 12px 16px;">Manage Blog</a></li>
                    <li style="margin-bottom: 8px;"><a href="/" style="color: var(--green-200); display: block; padding: 12px 16px;">View Site</a></li>
                    <li style="margin-top: 30px;"><a href="logout.php" style="color: var(--green-400); display: block; padding: 12px 16px;">Logout</a></li>
                </ul>
            </nav>
        </aside>
        
        <main class="admin-content">
            <h1 style="margin-bottom: 30px;">Dashboard</h1>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
                <div class="admin-card">
                    <div style="font-size: 0.875rem; color: var(--gray-500); margin-bottom: 8px;">Total Properties</div>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--green-600);"><?= count($properties) ?></div>
                </div>
                <div class="admin-card">
                    <div style="font-size: 0.875rem; color: var(--gray-500); margin-bottom: 8px;">Total Leads</div>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--green-600);"><?= count($leads) ?></div>
                </div>
                <div class="admin-card">
                    <div style="font-size: 0.875rem; color: var(--gray-500); margin-bottom: 8px;">Blog Posts</div>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--green-600);"><?= count($blogPosts) ?></div>
                </div>
                <div class="admin-card">
                    <div style="font-size: 0.875rem; color: var(--gray-500); margin-bottom: 8px;">Featured</div>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--green-600);"><?= count(array_filter($properties, fn($p) => !empty($p['featured']))) ?></div>
                </div>
            </div>
            
            <div class="admin-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                    <h2 style="font-size: 1.25rem;">Properties</h2>
                    <a href="add-property.php" class="btn btn-primary btn-sm">Add Property</a>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($properties as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td><?= htmlspecialchars($p['title']) ?></td>
                                <td><span class="badge badge-<?= $p['tenure'] === 'sale' ? 'sale' : 'rent' ?>"><?= ucfirst($p['type']) ?></span></td>
                                <td>
                                    <?php if ($p['tenure'] === 'rent'): ?>
                                    £<?= number_format($p['price']) ?>/mo
                                    <?php else: ?>
                                    £<?= number_format($p['price']) ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($p['featured'])): ?>
                                    <span class="badge badge-featured">Featured</span>
                                    <?php endif; ?>
                                    <?php if (!empty($p['new_home'])): ?>
                                    <span class="badge badge-new">New</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="edit-property.php?id=<?= $p['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                                    <a href="delete-property.php?id=<?= $p['id'] ?>" class="btn btn-sm" style="color: #dc2626;" onclick="return confirm('Are you sure you want to delete this property?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
