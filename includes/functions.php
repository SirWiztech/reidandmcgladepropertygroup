<?php
require_once __DIR__ . '/config.php';

// Read JSON file
function readJson($filename) {
    $path = DATA_PATH . '/' . $filename;
    if (!file_exists($path)) return [];
    $data = file_get_contents($path);
    return json_decode($data, true) ?? [];
}

// Write JSON file (atomic)
function writeJson($filename, $data) {
    $path = DATA_PATH . '/' . $filename;
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
}

// Get all properties with optional filters
function getProperties($filters = []) {
    $properties = readJson('properties.json');
    // Apply filters: location, price min/max, bedrooms, type, buy/rent, lifestyle
    if (!empty($filters)) {
        $properties = array_filter($properties, function($p) use ($filters) {
            foreach ($filters as $key => $value) {
                if ($value === '' || $value === null) continue;
                if ($key === 'min_price' && $p['price'] < $value) return false;
                if ($key === 'max_price' && $p['price'] > $value) return false;
                if ($key === 'bedrooms' && $p['bedrooms'] != $value) return false;
                if ($key === 'type' && $p['type'] != $value) return false;
                if ($key === 'tenure' && $p['tenure'] != $value) return false;
                if ($key === 'lifestyle' && !in_array($value, $p['lifestyle'] ?? [])) return false;
                if ($key === 'location' && stripos($p['location'], $value) === false) return false;
                if ($key === 'sold' && empty($p['sold'])) return false;
            }
            // By default, hide sold properties from listings
            if (!isset($filters['sold']) && !isset($filters['show_sold']) && !empty($p['sold'])) return false;
            return true;
        });
    }
    return array_values($properties);
}

// Get single property by ID
function getProperty($id) {
    $properties = readJson('properties.json');
    foreach ($properties as $p) {
        if ($p['id'] == $id) return $p;
    }
    return null;
}

// Save property (add or update)
function saveProperty($property) {
    $properties = readJson('properties.json');
    if (isset($property['id']) && $property['id']) {
        // update
        foreach ($properties as &$p) {
            if ($p['id'] == $property['id']) {
                $p = $property;
                break;
            }
        }
    } else {
        // new – generate ID
        $property['id'] = count($properties) ? max(array_column($properties, 'id')) + 1 : 1;
        $properties[] = $property;
    }
    writeJson('properties.json', $properties);
    return $property['id'];
}

// Delete property
function deleteProperty($id) {
    $properties = readJson('properties.json');
    $properties = array_filter($properties, function($p) use ($id) {
        return $p['id'] != $id;
    });
    writeJson('properties.json', array_values($properties));
}

// Log lead to CSV (backup) and send email
function logLead($data) {
    $csv = DATA_PATH . '/leads.csv';
    $handle = fopen($csv, 'a');
    if ($handle) {
        fputcsv($handle, array_merge([date('Y-m-d H:i:s')], $data));
        fclose($handle);
    }
    // Send email to admin
    $subject = "New Lead: " . ($data['type'] ?? 'General');
    $message = "Name: " . ($data['name'] ?? '') . "\n"
             . "Email: " . ($data['email'] ?? '') . "\n"
             . "Phone: " . ($data['phone'] ?? '') . "\n"
             . "Message: " . ($data['message'] ?? '') . "\n"
             . "Postcode: " . ($data['postcode'] ?? '');
    mail(ADMIN_EMAIL, $subject, $message);
}

// Get branches
function getBranches() {
    return readJson('branches.json');
}

// Get reviews
function getReviews() {
    return readJson('reviews.json');
}

// Get blog posts
function getBlogPosts($limit = null) {
    $posts = readJson('blog.json');
    usort($posts, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
    if ($limit) return array_slice($posts, 0, $limit);
    return $posts;
}

function getBlogPost($slug) {
    $posts = readJson('blog.json');
    foreach ($posts as $p) {
        if ($p['slug'] == $slug) return $p;
    }
    return null;
}
?>
