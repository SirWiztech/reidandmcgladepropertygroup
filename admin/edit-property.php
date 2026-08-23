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
        'agent' => $_POST['agent'] ?? 'Reid & McGlade'
    ];
    saveProperty($property);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Property - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="admin">
    <div class="container">
        <h1>Edit Property</h1>
        <a href="index.php">&larr; Back to Dashboard</a>
        <form method="POST" style="max-width: 600px; margin-top: 20px;">
            <div class="form-group">
                <label>Title *</label>
                <input type="text" name="title" value="<?= htmlspecialchars($property['title']) ?>" required>
            </div>
            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" rows="4" required><?= htmlspecialchars($property['description']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Price (£) *</label>
                <input type="number" name="price" value="<?= $property['price'] ?>" required>
            </div>
            <div class="form-group">
                <label>Tenure</label>
                <select name="tenure">
                    <option value="sale" <?= $property['tenure'] == 'sale' ? 'selected' : '' ?>>For Sale</option>
                    <option value="rent" <?= $property['tenure'] == 'rent' ? 'selected' : '' ?>>To Rent</option>
                </select>
            </div>
            <div class="form-group">
                <label>Type</label>
                <select name="type">
                    <?php foreach (['house','flat','bungalow','cottage','land'] as $type): ?>
                    <option value="<?= $type ?>" <?= $property['type'] == $type ? 'selected' : '' ?>><?= ucfirst($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Bedrooms</label>
                <input type="number" name="bedrooms" value="<?= $property['bedrooms'] ?>">
            </div>
            <div class="form-group">
                <label>Bathrooms</label>
                <input type="number" name="bathrooms" value="<?= $property['bathrooms'] ?>">
            </div>
            <div class="form-group">
                <label>Receptions</label>
                <input type="number" name="receptions" value="<?= $property['receptions'] ?>">
            </div>
            <div class="form-group">
                <label>Location *</label>
                <input type="text" name="location" value="<?= htmlspecialchars($property['location']) ?>" required>
            </div>
            <div class="form-group">
                <label>Postcode</label>
                <input type="text" name="postcode" value="<?= htmlspecialchars($property['postcode'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Latitude</label>
                <input type="number" step="any" name="latitude" value="<?= $property['latitude'] ?? '' ?>">
            </div>
            <div class="form-group">
                <label>Longitude</label>
                <input type="number" step="any" name="longitude" value="<?= $property['longitude'] ?? '' ?>">
            </div>
            <div class="form-group">
                <label>Images (comma-separated filenames)</label>
                <input type="text" name="images" value="<?= htmlspecialchars(implode(', ', $property['images'] ?? [])) ?>">
            </div>
            <div class="form-group">
                <label>Lifestyle Tags (comma-separated)</label>
                <input type="text" name="lifestyle" value="<?= htmlspecialchars(implode(', ', $property['lifestyle'] ?? [])) ?>">
            </div>
            <div class="form-group">
                <label>Agent</label>
                <input type="text" name="agent" value="<?= htmlspecialchars($property['agent'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" name="featured" <?= !empty($property['featured']) ? 'checked' : '' ?>> Featured Property
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
</body>
</html>
