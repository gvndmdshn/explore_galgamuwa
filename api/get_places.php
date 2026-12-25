<?php
// api/get_places.php
require_once '../config/db.php';

// Get query parameters for filtering (if any)
$category = $_GET['category'] ?? '';
$max_distance = $_GET['distance'] ?? 25; // Default max distance radius is 25 km

try {
    // Base SQL query using prepared statements to prevent SQL injection (SRS SE-2)[cite: 9]
    $sql = "SELECT * FROM destinations WHERE distance_km <= :distance";
    $params = [':distance' => $max_distance];

    // Append category filter if specified and not 'All'
    if (!empty($category) && $category !== 'All') {
        $sql .= " AND category = :category";
        $params[':category'] = $category;
    }

    $sql .= " ORDER BY distance_km ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $destinations = $stmt->fetchAll();

    // Send JSON response back to the frontend
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'count' => count($destinations),
        'data' => $destinations
    ]);

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>