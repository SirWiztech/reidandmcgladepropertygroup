<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'] ?? 0;
$property = getProperty($id);

if (!$property) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $property = [
        'id' => $id,
        'title' => $_POST['title'] ?? '',
        'description' => $_POST['description'] ?? '',
        'price' => (int)($_POST['price'] ?? 0),
        'tenure' => $_POST['tenure'] ?? 'sale',
        'type' => $_POST['type'] ?? 'house',
        'bedrooms' => (int)($_POST['bedrooms'] ?? 0),
        'bathrooms' => (int)($_POST['bathrooms'] ?? 0),
        'receptions' => (int)($_POST['receptions'] ?? 0),
        'location' => $_POST['location'] ?? '',
        'postcode' => $_POST['postcode'] ?? '',
        'latitude' => (float)($_POST['latitude'] ?? 0),
        'longitude' => (float)($_POST['longitude'] ?? 0),
        'images' => !empty($_POST['images']) ? array_map('trim', explode(',', $_POST['images'])) : [],
        'lifestyle' => !empty($_POST['lifestyle']) ? array_map('trim', explode(',', $_POST['lifestyle'])) : [],
        'featured' => isset($_POST['featured']),
        'new_home' => isset($_POST['new_home']),
        'sold' => isset($_POST['sold']),
        'agent' => $_POST['agent'] ?? 'Reid & McGlade'
    ];
    saveProperty($property);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Property - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <div class="admin-layout">
        <?php require_once 'includes/sidebar.php'; ?>

        <main class="admin-content">
            <div class="admin-page-header">
                <a href="index.php" class="admin-back-link"><i class='bx bx-arrow-back'></i> Back to Dashboard</a>
                <h1><i class='bx bx-edit'></i> Edit Property</h1>
                <p>Updating: <strong><?= htmlspecialchars($property['title']) ?></strong></p>
            </div>

            <form method="POST" class="admin-form">
                <!-- Basic Info -->
                <div class="admin-card">
                    <h2 class="admin-card-title"><i class='bx bx-info-circle'></i> Basic Information</h2>

                    <div class="form-group">
                        <label for="title">Property Title *</label>
                        <input type="text" id="title" name="title" value="<?= htmlspecialchars($property['title']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" rows="5" required><?= htmlspecialchars($property['description']) ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="tenure">Tenure *</label>
                            <select id="tenure" name="tenure">
                                <option value="sale" <?= $property['tenure'] == 'sale' ? 'selected' : '' ?>>For Sale</option>
                                <option value="rent" <?= $property['tenure'] == 'rent' ? 'selected' : '' ?>>To Rent</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="type">Property Type *</label>
                            <select id="type" name="type">
                                <?php foreach (['house','flat','bungalow','cottage','land'] as $type): ?>
                                <option value="<?= $type ?>" <?= $property['type'] == $type ? 'selected' : '' ?>><?= ucfirst($type) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Price & Features -->
                <div class="admin-card">
                    <h2 class="admin-card-title"><i class='bx bx-pound'></i> Price & Features</h2>

                    <div class="form-row form-row-3">
                        <div class="form-group">
                            <label for="price">Price (£) *</label>
                            <input type="number" id="price" name="price" value="<?= $property['price'] ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="bedrooms">Bedrooms</label>
                            <input type="number" id="bedrooms" name="bedrooms" value="<?= $property['bedrooms'] ?>" min="0">
                        </div>
                        <div class="form-group">
                            <label for="bathrooms">Bathrooms</label>
                            <input type="number" id="bathrooms" name="bathrooms" value="<?= $property['bathrooms'] ?>" min="0">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="receptions">Reception Rooms</label>
                            <input type="number" id="receptions" name="receptions" value="<?= $property['receptions'] ?>" min="0">
                        </div>
                        <div class="form-group">
                            <label for="agent">Agent</label>
                            <input type="text" id="agent" name="agent" value="<?= htmlspecialchars($property['agent'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <!-- Location -->
                <div class="admin-card">
                    <h2 class="admin-card-title"><i class='bx bx-map'></i> Location</h2>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="location">Location *</label>
                            <input type="text" id="location" name="location" value="<?= htmlspecialchars($property['location']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="postcode">Postcode</label>
                            <input type="text" id="postcode" name="postcode" value="<?= htmlspecialchars($property['postcode'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="latitude">Latitude</label>
                            <input type="number" step="any" id="latitude" name="latitude" value="<?= $property['latitude'] ?? '' ?>">
                        </div>
                        <div class="form-group">
                            <label for="longitude">Longitude</label>
                            <input type="number" step="any" id="longitude" name="longitude" value="<?= $property['longitude'] ?? '' ?>">
                        </div>
                    </div>
                </div>

                <!-- Images & Tags -->
                <div class="admin-card">
                    <h2 class="admin-card-title"><i class='bx bx-image'></i> Images & Tags</h2>

                    <div class="form-group">
                        <label for="images">Image Filenames (comma-separated)</label>
                        <input type="text" id="images" name="images" value="<?= htmlspecialchars(implode(', ', $property['images'] ?? [])) ?>">
                        <span class="form-hint">Enter filenames from the /uploads/ directory, separated by commas.</span>
                    </div>

                    <div class="form-group">
                        <label for="lifestyle">Lifestyle Tags (comma-separated)</label>
                        <input type="text" id="lifestyle" name="lifestyle" value="<?= htmlspecialchars(implode(', ', $property['lifestyle'] ?? [])) ?>">
                        <span class="form-hint">Used to categorise properties by lifestyle (e.g. family, first-time buyer, investor).</span>
                    </div>
                </div>

                <!-- Status -->
                <div class="admin-card">
                    <h2 class="admin-card-title"><i class='bx bx-toggle-left'></i> Status</h2>

                    <div class="admin-checkbox-group">
                        <label class="admin-checkbox">
                            <input type="checkbox" name="featured" <?= !empty($property['featured']) ? 'checked' : '' ?>>
                            <span class="admin-checkbox-label">
                                <strong>Featured Property</strong>
                                <span>Shown prominently on the homepage and search results.</span>
                            </span>
                        </label>
                        <label class="admin-checkbox">
                            <input type="checkbox" name="new_home" <?= !empty($property['new_home']) ? 'checked' : '' ?>>
                            <span class="admin-checkbox-label">
                                <strong>New Listing</strong>
                                <span>Display a "New" badge on the property card.</span>
                            </span>
                        </label>
                        <label class="admin-checkbox">
                            <input type="checkbox" name="sold" <?= !empty($property['sold']) ? 'checked' : '' ?>>
                            <span class="admin-checkbox-label">
                                <strong>Sold / Let</strong>
                                <span>Mark this property as sold or let. It will be hidden from public listings.</span>
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Submit -->
                <div class="admin-form-actions">
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class='bx bx-check'></i> Save Changes</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
