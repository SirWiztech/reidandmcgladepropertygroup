<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit;
}

$csvPath = DATA_PATH . '/leads.csv';
$leads = file_exists($csvPath) ? array_map('str_getcsv', file($csvPath)) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Leads - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <div class="admin-layout">
        <?php require_once 'includes/sidebar.php'; ?>

        <main class="admin-content">
            <div class="admin-page-header">
                <a href="index.php" class="admin-back-link"><i class='bx bx-arrow-back'></i> Back to Dashboard</a>
                <h1><i class='bx bx-message-dots'></i> Leads <span class="admin-count-badge"><?= count($leads) ?></span></h1>
                <p>All enquiries submitted through the website contact forms.</p>
            </div>

            <?php if (empty($leads)): ?>
            <div class="admin-card admin-empty-state">
                <i class='bx bx-inbox'></i>
                <h3>No leads yet</h3>
                <p>Leads will appear here once visitors submit enquiries through your website.</p>
            </div>
            <?php else: ?>
            <div class="admin-card">
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Postcode</th>
                                <th>Message</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($leads as $lead): ?>
                            <tr>
                                <td><?= $lead[0] ?? '' ?></td>
                                <td><span class="badge badge-sale"><?= htmlspecialchars($lead[1] ?? '') ?></span></td>
                                <td><?= htmlspecialchars($lead[2] ?? '') ?></td>
                                <td><a href="mailto:<?= htmlspecialchars($lead[3] ?? '') ?>"><?= htmlspecialchars($lead[3] ?? '') ?></a></td>
                                <td><?= htmlspecialchars($lead[4] ?? '') ?></td>
                                <td><?= htmlspecialchars($lead[6] ?? '') ?></td>
                                <td><?= htmlspecialchars($lead[5] ?? '') ?></td>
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
