<?php
$pageTitle = 'Our Branches';
require_once 'includes/functions.php';

$branches = getBranches();
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <h1>Our Branches</h1>
    <p>Visit us in person or get in touch by phone or email.</p>

    <div class="property-grid">
        <?php foreach ($branches as $branch): ?>
        <div class="property-card" style="padding: 24px;">
            <h3><?= $branch['name'] ?></h3>
            <p><strong>Address:</strong> <?= $branch['address'] ?></p>
            <p><strong>Phone:</strong> <a href="tel:<?= $branch['phone'] ?>"><?= $branch['phone'] ?></a></p>
            <p><strong>Email:</strong> <a href="mailto:<?= $branch['email'] ?>"><?= $branch['email'] ?></a></p>
            <p><strong>Hours:</strong> <?= $branch['hours'] ?></p>
            <div id="branch-map-<?= $branch['id'] ?>" style="height:200px; margin-top: 16px; border-radius: 8px;"></div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
<?php foreach ($branches as $branch): ?>
(function() {
    var map = L.map('branch-map-<?= $branch['id'] ?>').setView([<?= $branch['latitude'] ?>, <?= $branch['longitude'] ?>], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    L.marker([<?= $branch['latitude'] ?>, <?= $branch['longitude'] ?>]).addTo(map)
        .bindPopup('<?= $branch['name'] ?>');
})();
<?php endforeach; ?>
</script>

<?php include 'includes/footer.php'; ?>
