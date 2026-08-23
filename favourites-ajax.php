<?php
session_start();
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';
$id = (int)($input['id'] ?? 0);

if (!isset($_SESSION['favourites'])) {
    $_SESSION['favourites'] = [];
}

if ($action === 'add' && $id) {
    if (!in_array($id, $_SESSION['favourites'])) {
        $_SESSION['favourites'][] = $id;
    }
} elseif ($action === 'remove' && $id) {
    $_SESSION['favourites'] = array_values(array_filter($_SESSION['favourites'], function($fid) use ($id) {
        return $fid !== $id;
    }));
}

echo json_encode([
    'success' => true,
    'count' => count($_SESSION['favourites']),
    'favourites' => $_SESSION['favourites']
]);
?>
