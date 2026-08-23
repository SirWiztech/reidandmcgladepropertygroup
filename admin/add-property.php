<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $property = [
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
    $id = saveProperty($property);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Property - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="admin">
    <div class="container">
        <h1>Add Property</h1>
        <a href="index.php">&larr; Back to Dashboard</a>
        <form method="POST" style="max-width: 600px; margin-top: 20px;">
            <div class="form-group">
                <label>Title *</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label>Price (£) *</label>
                <input type="number" name="price" required>
            </div>
            <div class="form-group">
                <label>Tenure</label>
                <select name="tenure">
                    <option value="sale">For Sale</option>
                    <option value="rent">To Rent</option>
                </select>
            </div>
            <div class="form-group">
                <label>Type</label>
                <select name="type">
                    <option value="house">House</option>
                    <option value="flat">Flat</option>
                    <option value="bungalow">Bungalow</option>
                    <option value="cottage">Cottage</option>
                    <option value="land">Land</option>
                </select>
            </div>
            <div class="form-group">
                <label>Bedrooms</label>
                <input type="number" name="bedrooms" value="0">
            </div>
            <div class="form-group">
                <label>Bathrooms</label>
                <input type="number" name="bathrooms" value="0">
            </div>
            <div class="form-group">
                <label>Receptions</label>
                <input type="number" name="receptions" value="0">
            </div>
            <div class="form-group">
                <label>Location *</label>
                <input type="text" name="location" placeholder="e.g. Flint, CH6" required>
            </div>
            <div class="form-group">
                <label>Postcode</label>
                <input type="text" name="postcode">
            </div>
            <div class="form-group">
                <label>Latitude</label>
                <input type="number" step="any" name="latitude">
            </div>
            <div class="form-group">
                <label>Longitude</label>
                <input type="number" step="any" name="longitude">
            </div>
            <div class="form-group">
                <label>Images (comma-separated filenames)</label>
                <input type="text" name="images" placeholder="e.g. property1_1.jpg, property1_2.jpg">
            </div>
            <div class="form-group">
                <label>Lifestyle Tags (comma-separated)</label>
                <input type="text" name="lifestyle" placeholder="e.g. family, rural">
            </div>
            <div class="form-group">
                <label>Agent</label>
                <input type="text" name="agent" value="Reid & McGlade">
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" name="featured"> Featured Property
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Add Property</button>
        </form>
    </div>
</body>
</html>
