<?php

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?error=unauthorized");
    exit();
}

require_once 'db.php';

$error = '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch existing record
$sql = "SELECT * FROM destinations WHERE id = $id";
$result = mysqli_query($conn, $sql);
if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: admin.php");
    exit();
}
$place = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $distance = mysqli_real_escape_string($conn, $_POST['distance']);
    $latitude = floatval($_POST['latitude']);
    $longitude = floatval($_POST['longitude']);
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);

    if (!empty($name) && !empty($category)) {
        $update_sql = "UPDATE destinations SET 
                        name = '$name', 
                        category = '$category', 
                        description = '$description', 
                        distance = '$distance', 
                        latitude = $latitude, 
                        longitude = $longitude, 
                        image_url = '$image_url' 
                       WHERE id = $id";
        
        if (mysqli_query($conn, $update_sql)) {
            header("Location: admin.php?msg=updated");
            exit();
        } else {
            $error = "Error updating record: " . mysqli_error($conn);
        }
    } else {
        $error = "Name and Category fields are required!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Destination - Admin Portal</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background: #f4f6f7; color: #333; }
        .navbar { background: #2c3e50; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h2 { margin: 0; font-size: 1.4rem; }
        .navbar nav a { color: white; text-decoration: none; margin-left: 20px; font-weight: 600; }
        
        .container { max-width: 700px; margin: 30px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        h3 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 0.9rem; color: #444; }
        input[type="text"], select, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.9rem; }
        textarea { resize: vertical; height: 100px; }
        
        .btn-submit { background: #f39c12; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 0.9rem; }
        .btn-submit:hover { background: #d68910; }
        .btn-back { background: #7f8c8d; color: white; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; display: inline-block; margin-left: 10px; font-size: 0.9rem; }
        .btn-back:hover { background: #6c7a89; }
        
        .error { background: #fadbd8; color: #900c3f; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="navbar">
    <h2>🌿 Admin Portal</h2>
    <nav>
        <a href="admin.php">Back to Dashboard</a>
    </nav>
</div>

<div class="container">
    <h3>Edit Destination #<?php echo $place['id']; ?></h3>
    <?php if(!empty($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Destination Name:</label>
            <input type="text" name="name" required value="<?php echo htmlspecialchars($place['name']); ?>">
        </div>
        <div class="form-group">
            <label>Category:</label>
            <select name="category" required>
                <option value="Historical" <?php if($place['category']=='Historical') echo 'selected'; ?>>Historical</option>
                <option value="Religious Site" <?php if($place['category']=='Religious Site') echo 'selected'; ?>>Religious Site</option>
                <option value="Lakes" <?php if($place['category']=='Lakes') echo 'selected'; ?>>Lakes</option>
                <option value="Heritage" <?php if($place['category']=='Heritage') echo 'selected'; ?>>Heritage</option>
                <option value="Places to Eat" <?php if($place['category']=='Places to Eat') echo 'selected'; ?>>Places to Eat</option>
            </select>
        </div>
        <div class="form-group">
            <label>Description:</label>
            <textarea name="description"><?php echo htmlspecialchars($place['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label>Distance (from Galgamuwa Town):</label>
            <input type="text" name="distance" value="<?php echo htmlspecialchars($place['distance']); ?>">
        </div>
        <div class="form-group">
            <label>Latitude:</label>
            <input type="text" name="latitude" value="<?php echo $place['latitude']; ?>">
        </div>
        <div class="form-group">
            <label>Longitude:</label>
            <input type="text" name="longitude" value="<?php echo $place['longitude']; ?>">
        </div>
        <div class="form-group">
            <label>Image Path / URL:</label>
            <input type="text" name="image_url" value="<?php echo htmlspecialchars($place['image_url']); ?>">
        </div>
        
        <button type="submit" class="btn-submit">Update Destination</button>
        <a href="admin.php" class="btn-back">Cancel</a>
    </form>
</div>

</body>
</html>