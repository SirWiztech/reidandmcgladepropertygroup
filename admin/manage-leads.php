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
<html>
<head>
    <title>Manage Leads - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="admin">
    <div class="container">
        <h1>Leads (<?= count($leads) ?>)</h1>
        <a href="index.php">&larr; Back to Dashboard</a>
        <?php if (empty($leads)): ?>
        <p>No leads yet.</p>
        <?php else: ?>
        <table>
            <tr><th>Date</th><th>Type</th><th>Name</th><th>Email</th><th>Phone</th><th>Postcode</th><th>Message</th></tr>
            <?php foreach ($leads as $lead): ?>
            <tr>
                <td><?= $lead[0] ?? '' ?></td>
                <td><?= $lead[1] ?? '' ?></td>
                <td><?= $lead[2] ?? '' ?></td>
                <td><?= $lead[3] ?? '' ?></td>
                <td><?= $lead[4] ?? '' ?></td>
                <td><?= $lead[6] ?? '' ?></td>
                <td><?= $lead[5] ?? '' ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</body>
</html>
