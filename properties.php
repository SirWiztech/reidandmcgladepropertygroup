<?php
$pageTitle = 'Property Search';
require_once 'includes/functions.php';

$filters = [
    'location' => $_GET['location'] ?? '',
    'min_price' => $_GET['min_price'] ?? '',
    'max_price' => $_GET['max_price'] ?? '',
    'bedrooms' => $_GET['bedrooms'] ?? '',
    'tenure' => $_GET['tenure'] ?? '',
    'type' => $_GET['type'] ?? '',
    'lifestyle' => $_GET['lifestyle'] ?? ''
];
$properties = getProperties($filters);
?>
<?php include 'includes/header.php'; ?>

<div class="page-header">
    <div class="container">
        <h1>Properties <?= $filters['tenure'] == 'sale' ? 'for Sale' : ($filters['tenure'] == 'rent' ? 'to Rent' : '') ?></h1>
        <p>Browse our selection of properties across Flintshire and surrounding areas.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <!-- Search Filters -->
        <div style="background: var(--white); padding: 24px; border-radius: 12px; box-shadow: var(--shadow); margin-bottom: 40px;">
            <form method="GET" class="search-bar" style="box-shadow: none; padding: 0;">
                <div class="search-field">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" placeholder="Town or postcode" value="<?= htmlspecialchars($filters['location']) ?>">
                </div>
                <div class="search-field">
                    <label for="tenure">Type</label>
                    <select id="tenure" name="tenure">
                        <option value="">Buy or Rent</option>
                        <option value="sale" <?= $filters['tenure'] == 'sale' ? 'selected' : '' ?>>For Sale</option>
                        <option value="rent" <?= $filters['tenure'] == 'rent' ? 'selected' : '' ?>>To Rent</option>
                    </select>
                </div>
                <div class="search-field">
                    <label for="min_price">Min Price</label>
                    <input type="number" id="min_price" name="min_price" placeholder="£ Min" value="<?= $filters['min_price'] ?>">
                </div>
                <div class="search-field">
                    <label for="max_price">Max Price</label>
                    <input type="number" id="max_price" name="max_price" placeholder="£ Max" value="<?= $filters['max_price'] ?>">
                </div>
                <div class="search-field">
                    <label for="bedrooms">Bedrooms</label>
                    <select id="bedrooms" name="bedrooms">
                        <option value="">Any</option>
                        <?php for ($i=1; $i<=5; $i++): ?>
                        <option value="<?= $i ?>" <?= $filters['bedrooms'] == $i ? 'selected' : '' ?>><?= $i ?>+</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="search-field">
                    <label for="type">Property Type</label>
                    <select id="type" name="type">
                        <option value="">All Types</option>
                        <option value="house" <?= $filters['type'] == 'house' ? 'selected' : '' ?>>House</option>
                        <option value="flat" <?= $filters['type'] == 'flat' ? 'selected' : '' ?>>Flat</option>
                        <option value="cottage" <?= $filters['type'] == 'cottage' ? 'selected' : '' ?>>Cottage</option>
                        <option value="bungalow" <?= $filters['type'] == 'bungalow' ? 'selected' : '' ?>>Bungalow</option>
                        <option value="land" <?= $filters['type'] == 'land' ? 'selected' : '' ?>>Land</option>
                    </select>
                </div>
                <div class="search-field">
                    <label for="lifestyle">Lifestyle</label>
                    <select id="lifestyle" name="lifestyle">
                        <option value="">All Lifestyles</option>
                        <option value="city-living" <?= $filters['lifestyle'] == 'city-living' ? 'selected' : '' ?>>City Living</option>
                        <option value="rural" <?= $filters['lifestyle'] == 'rural' ? 'selected' : '' ?>>Rural</option>
                        <option value="waterside" <?= $filters['lifestyle'] == 'waterside' ? 'selected' : '' ?>>Waterside</option>
                        <option value="character" <?= $filters['lifestyle'] == 'character' ? 'selected' : '' ?>>Character</option>
                        <option value="luxury" <?= $filters['lifestyle'] == 'luxury' ? 'selected' : '' ?>>Luxury</option>
                        <option value="new-homes" <?= $filters['lifestyle'] == 'new-homes' ? 'selected' : '' ?>>New Homes</option>
                        <option value="eco-friendly" <?= $filters['lifestyle'] == 'eco-friendly' ? 'selected' : '' ?>>Eco-Friendly</option>
                        <option value="family" <?= $filters['lifestyle'] == 'family' ? 'selected' : '' ?>>Family</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    Search
                </button>
            </form>
        </div>

        <!-- Results -->
        <p style="margin-bottom: 24px; color: var(--gray-500);">Showing <?= count($properties) ?> propert<?= count($properties) == 1 ? 'y' : 'ies' ?></p>

        <?php if (empty($properties)): ?>
        <div style="text-align: center; padding: 60px 0;">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="var(--gray-300)" stroke-width="1.5" style="margin-bottom: 20px;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            <h3 style="color: var(--gray-400);">No properties found</h3>
            <p style="color: var(--gray-400);">Try adjusting your search criteria.</p>
            <a href="/properties.php" class="btn btn-secondary mt-2">Clear Filters</a>
        </div>
        <?php else: ?>
        <div class="property-grid">
            <?php foreach ($properties as $prop): ?>
            <div class="property-card">
                <div class="property-card-image">
                    <img src="/uploads/properties/<?= $prop['images'][0] ?? 'placeholder.jpg' ?>" alt="<?= $prop['title'] ?>">
                    <div class="property-badge">
                        <span class="badge badge-<?= $prop['tenure'] === 'sale' ? 'sale' : 'rent' ?>">
                            <?= $prop['tenure'] === 'sale' ? 'For Sale' : 'To Rent' ?>
                        </span>
                        <?php if (!empty($prop['new_home'])): ?>
                        <span class="badge badge-new">New Build</span>
                        <?php endif; ?>
                        <?php if (!empty($prop['featured'])): ?>
                        <span class="badge badge-featured">Featured</span>
                        <?php endif; ?>
                    </div>
                    <div class="property-card-fav" onclick="addFavourite(<?= $prop['id'] ?>)">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </div>
                </div>
                <div class="property-card-content">
                    <div class="property-card-price">
                        <?php if ($prop['tenure'] === 'rent'): ?>
                        £<?= number_format($prop['price']) ?> <span style="font-size: 1rem; font-weight: 400; color: var(--gray-500);">/month</span>
                        <?php else: ?>
                        £<?= number_format($prop['price']) ?>
                        <?php endif; ?>
                    </div>
                    <div class="property-card-location">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <?= $prop['location'] ?>
                    </div>
                    <div class="property-card-features">
                        <?php if ($prop['bedrooms'] > 0): ?>
                        <span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7"/><path d="M2 10h20"/></svg>
                            <?= $prop['bedrooms'] ?> bed<?= $prop['bedrooms'] != 1 ? 's' : '' ?>
                        </span>
                        <?php endif; ?>
                        <?php if ($prop['bathrooms'] > 0): ?>
                        <span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6 6.5 3.5a1.5 1.5 0 0 0-1-.5C4.683 3 4 3.683 4 4.5V17a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5"/></svg>
                            <?= $prop['bathrooms'] ?> bath<?= $prop['bathrooms'] != 1 ? 's' : '' ?>
                        </span>
                        <?php endif; ?>
                        <?php if ($prop['receptions'] > 0): ?>
                        <span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/></svg>
                            <?= $prop['receptions'] ?> rec
                        </span>
                        <?php endif; ?>
                    </div>
                    <a href="/property-detail.php?id=<?= $prop['id'] ?>" class="btn btn-primary" style="width: 100%;">View Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php
// Get sold properties for the recently sold section
$allProps = readJson('properties.json');
$soldProps = array_values(array_filter($allProps, function($p) { return !empty($p['sold']); }));
sort($soldProps);
$soldProps = array_slice($soldProps, 0, 4);
?>

<?php if (!empty($soldProps)): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-header" style="text-align: left;">
            <h2>Recently Sold</h2>
            <p>Our track record speaks for itself. Here are some properties we've successfully sold.</p>
        </div>
        <div class="property-grid">
            <?php foreach ($soldProps as $prop): ?>
            <div class="property-card" style="position: relative;">
                <div class="property-card-image">
                    <img src="/uploads/properties/<?= $prop['images'][0] ?? 'placeholder.jpg' ?>" alt="<?= $prop['title'] ?>">
                    <div class="property-badge">
                        <span class="badge" style="background: #dc2626; color: white;">SOLD</span>
                    </div>
                </div>
                <div class="property-card-content">
                    <div class="property-card-price">£<?= number_format($prop['price']) ?></div>
                    <div class="property-card-location">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <?= $prop['location'] ?>
                    </div>
                    <div class="property-card-features">
                        <span><?= $prop['bedrooms'] ?> beds</span>
                        <span><?= $prop['bathrooms'] ?> baths</span>
                        <span><?= $prop['receptions'] ?> recs</span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
