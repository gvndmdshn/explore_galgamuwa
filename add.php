<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $distance = trim($_POST['distance']);
    $description = trim($_POST['description']);
    $latitude = trim($_POST['latitude']);
    $longitude = trim($_POST['longitude']);
    
    $image_name = '';

    // Image Upload Logic -> assets/images/places/
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $target_dir = "assets/images/places/";
        
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        $allowed_types = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($file_tmp, $target_file)) {
                $image_name = $file_name; 
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG & WEBP files are allowed.";
        }
    }

    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO destinations (name, category, distance, description, image, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $name, $category, $distance, $description, $image_name, $latitude, $longitude);
        
        if ($stmt->execute()) {
            header("Location: admin.php?msg=added");
            exit();
        } else {
            $error = "Database Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Destination - Admin Portal</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f7; margin: 0; padding: 0; }
        .navbar { background: #2c3e50; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h2 { margin: 0; font-size: 1.3rem; }
        .navbar nav a { color: white; text-decoration: none; margin-left: 15px; font-weight: 600; font-size: 0.9rem; }
        
        .container { max-width: 600px; margin: 30px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        h3 { margin-top: 0; color: #2c3e50; margin-bottom: 20px; text-align: center; }
        
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 0.9rem; color: #444; }
        input[type="text"], textarea, select, input[type="file"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.9rem; }
        textarea { resize: vertical; height: 100px; }
        
        .btn-submit { background: #27ae60; color: white; border: none; width: 100%; padding: 12px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 1rem; margin-top: 10px; }
        .btn-submit:hover { background: #219653; }
        
        .error { background: #fadbd8; color: #900c3f; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.9rem; text-align: center; }
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #7f8c8d; font-size: 0.85rem; }
        .back-link:hover { color: #2c3e50; }
    </style>
</head>
<body>

<div class="navbar">
    <h2>🌿 Admin Portal</h2>
    <nav>
        <a href="admin.php">Dashboard</a>
        <a href="logout.php" style="color: #e74c3c;">Logout</a>
    </nav>
</div>

<div class="container">
    <h3>Add New Destination</h3>
    <?php if(!empty($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label>Destination Name:</label>
            <input type="text" name="name" required placeholder="e.g. Yapahuwa Rock Fortress">
        </div>
        <div class="form-group">
            <label>Category:</label>
            <select name="category" required>
                <option value="">Select Category</option>
                <option value="Heritage">Heritage</option>
                <option value="Lake">Lake / Wewa</option>
                <option value="Religious">Religious Site</option>
                <option value="Nature">Nature / Park</option>
            </select>
        </div>
        <div class="form-group">
            <label>Distance (from Galgamuwa):</label>
            <input type="text" name="distance" required placeholder="e.g. 4.5 km">
        </div>
        <div class="form-group">
            <label>Description:</label>
            <textarea name="description" required placeholder="Write a short description..."></textarea>
        </div>
        <div class="form-group">
            <label>Destination Photo:</label>
            <input type="file" name="image" accept="image/*" required>
            <small style="color: #666; font-size: 0.8rem;">Images will be saved to assets/images/places/</small>
        </div>
        <div class="form-group">
            <label>Latitude:</label>
            <input type="text" name="latitude" required placeholder="e.g. 7.9680">
        </div>
        <div class="form-group">
            <label>Longitude:</label>
            <input type="text" name="longitude" required placeholder="e.g. 80.1690">
        </div>
        <button type="submit" class="btn-submit">Add Destination</button>
    </form>
    <a href="admin.php" class="back-link">&larr; Back to Dashboard</a>
</div>

</body>
</html>