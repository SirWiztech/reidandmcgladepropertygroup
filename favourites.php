<?php
$pageTitle = 'My Favourites';
require_once 'includes/functions.php';

$favIds = $_SESSION['favourites'] ?? [];
$favourites = [];
foreach ($favIds as $id) {
    $prop = getProperty($id);
    if ($prop) $favourites[] = $prop;
}
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <h1>My Favourites</h1>

    <?php if (empty($favourites)): ?>
    <p>You haven't saved any properties yet. Browse our <a href="/properties.php">properties</a> and click the ❤️ button to add favourites.</p>
    <?php else: ?>
    <p>You have <?= count($favourites) ?> saved propert<?= count($favourites) == 1 ? 'y' : 'ies' ?>.</p>
    <div class="property-grid favourites-list">
        <?php foreach ($favourites as $prop): ?>
        <div class="property-card">
            <img src="/uploads/properties/<?= $prop['images'][0] ?? 'placeholder.jpg' ?>" alt="<?= $prop['title'] ?>">
            <div class="content">
                <div class="price">£<?= number_format($prop['price']) ?></div>
                <div class="address"><?= $prop['location'] ?></div>
                <div class="details">
                    <span><?= $prop['bedrooms'] ?> beds</span>
                    <span><?= $prop['bathrooms'] ?> baths</span>
                    <span><?= $prop['receptions'] ?> receptions</span>
                </div>
                <a href="/property-detail.php?id=<?= $prop['id'] ?>" class="btn btn-primary">View Details</a>
                <button onclick="removeFavourite(<?= $prop['id'] ?>)" class="btn btn-outline" style="color:var(--green); border-color:var(--green); margin-top:8px;">Remove</button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
