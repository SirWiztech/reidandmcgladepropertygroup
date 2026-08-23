<?php
$pageTitle = 'Property Details';
require_once 'includes/functions.php';

$id = $_GET['id'] ?? 0;
$property = getProperty($id);
if (!$property) {
    header('Location: /properties.php');
    exit;
}
?>
<?php include 'includes/header.php'; ?>

<div class="container property-detail">
    <div class="gallery">
        <?php foreach ($property['images'] as $img): ?>
        <img src="/uploads/properties/<?= $img ?>" alt="<?= $property['title'] ?>" class="detail-img">
        <?php endforeach; ?>
    </div>
    <div class="detail-info">
        <h1><?= $property['title'] ?></h1>
        <p class="price">£<?= number_format($property['price']) ?></p>
        <p><strong>Address:</strong> <?= $property['location'] ?></p>
        <p><strong>Bedrooms:</strong> <?= $property['bedrooms'] ?> | Bathrooms: <?= $property['bathrooms'] ?> | Receptions: <?= $property['receptions'] ?></p>
        <p><?= nl2br($property['description']) ?></p>
        <div id="map" style="height:300px; margin: 20px 0;"></div>
        <a href="/valuation.php?property=<?= $property['id'] ?>" class="btn btn-primary">Request Viewing</a>
        <a href="#" onclick="addFavourite(<?= $property['id'] ?>)" class="btn btn-outline">❤️ Add to Favourites</a>
    </div>
</div>

<script>
    // Initialize map
    var map = L.map('map').setView([<?= $property['latitude'] ?>, <?= $property['longitude'] ?>], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    L.marker([<?= $property['latitude'] ?>, <?= $property['longitude'] ?>]).addTo(map)
        .bindPopup('<?= $property['title'] ?>');
</script>

<?php include 'includes/footer.php'; ?>
