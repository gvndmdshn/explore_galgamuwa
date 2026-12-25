<?php
// admin/dashboard.php
session_start();
require_once '../config/db.php';

// 1. Session Expiration Control (SRS SE-3: Expire after 30 mins inactivity)
$timeout_duration = 1800; // 30 minutes in seconds
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) >$timeout_duration) {
    session_unset();
    session_destroy();
    header('Location: login.php?timeout=1');
    exit();
}
$_SESSION['last_activity'] = time();

$message = '';$error = '';

// 2. Handle CRUD Operations (Add & Delete Destinations)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action =$_POST['action'] ?? '';

    if ($action === 'create') {
        $name = trim($_POST['name'] ?? '');
        $category =$_POST['category'] ?? '';
        $distance =$_POST['distance'] ?? 0;
        $lat =$_POST['latitude'] ?? 0;
        $lng =$_POST['longitude'] ?? 0;
        $description = trim($_POST['description'] ?? '');
        $safety = trim($_POST['safety_warning'] ?? '');

        if (!empty($name) && !empty($category)) {
            try {
                // Prepared statement to prevent SQL Injection (SRS SE-2)
                $stmt =$pdo->prepare("
                    INSERT INTO destinations (name, category, distance_km, latitude, longitude, description, safety_warning, created_by)
                    VALUES (:name, :category, :distance, :lat, :lng, :description, :safety, :created_by)
                ");
                $stmt->execute([
                    ':name' => $name,
                    ':category' => $category,
                    ':distance' => $distance,
                    ':lat' => $lat,
                    ':lng' => $lng,
                    ':description' => $description,
                    ':safety' => $safety,
                    ':created_by' => $_SESSION['user_id']
                ]);
                $message = 'Destination added successfully!';
            } catch (Exception $e) {
                $error = 'Failed to add destination: ' .$e->getMessage();
            }
        } else {
            $error = 'Please fill in required fields.';
        }
    } elseif ($action === 'delete') {
        $dest_id =$_POST['destination_id'] ?? 0;
        if ($dest_id) {
            try {
                $stmt =$pdo->prepare("DELETE FROM destinations WHERE destination_id = :id");
                $stmt->execute([':id' => $dest_id]);$message = 'Destination deleted successfully!';
            } catch (Exception $e) {
                $error = 'Failed to delete destination: ' .$e->getMessage();
            }
        }
    }
}

// 3. Fetch All Current Destinations
$destinations =$pdo->query("SELECT * FROM destinations ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Explore Galgamuwa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
    <header class="admin-header">
        <h2>Explore Galgamuwa - Admin Dashboard</h2>
        <div>
            <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> (<?php echo htmlspecialchars($_SESSION['role']); ?>)</span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </header>

    <main class="admin-main">
        <?php if ($message): ?>
            <div class="alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- Create Destination Form -->
        <section class="admin-section">
            <h3>Add New Destination Profile</h3>
            <form action="dashboard.php" method="POST" class="crud-form">
                <input type="hidden" name="action" value="create">
                <div class="form-row">
                    <input type="text" name="name" placeholder="Place Name *" required>
                    <select name="category" required>
                        <option value="">Select Category *</option>
                        <option value="Heritage">Heritage</option>
                        <option value="Lakes">Lakes</option>
                        <option value="Religious Site">Religious Site</option>
                        <option value="Places to Eat">Places to Eat</option>
                    </select>
                    <input type="number" step="0.01" name="distance" placeholder="Distance from town (km) *" required>
                </div>
                <div class="form-row">
                    <input type="number" step="0.000001" name="latitude" placeholder="Latitude" required>
                    <input type="number" step="0.000001" name="longitude" placeholder="Longitude" required>
                </div>
                <div class="form-row">
                    <textarea name="description" placeholder="Historical/Cultural Description"></textarea>
                    <textarea name="safety_warning" placeholder="Safety Warnings (e.g., Wild Elephants / Dress Code)"></textarea>
                </div>
                <button type="submit" class="btn-primary">Save Destination</button>
            </form>
        </section>

        <!-- Manage Existing Destinations -->
        <section class="admin-section">
            <h3>Cataloged Attractions</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Distance (km)</th>
                        <th>Safety Warning</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($destinations as$place): ?>
                        <tr>
                            <td><?php echo $place['destination_id']; ?></td>
                            <td><?php echo htmlspecialchars($place['name']); ?></td>
                            <td><?php echo htmlspecialchars($place['category']); ?></td>
                            <td><?php echo $place['distance_km']; ?></td>
                            <td><?php echo