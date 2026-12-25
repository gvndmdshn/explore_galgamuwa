<?php
session_start();
require_once 'db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: explore.php");
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM destinations WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: explore.php");
    exit();
}

$place = $result->fetch_assoc();
$img_file = !empty($place['image']) ? $place['image'] : 'home_page.jpeg';
$img_path = "assets/images/places/" . $img_file;
if (!file_exists($img_path)) {
    $img_path = "assets/images/" . $img_file;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($place['name']); ?> - Explore Galgamuwa</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background: #f4f6f7; color: #333; }
        
        /* Navbar */
        .navbar { background: #2c3e50; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.15); flex-wrap: wrap; gap: 10px; }
        .navbar h2 { margin: 0; font-size: 1.4rem; }
        .navbar nav { display: flex; align-items: center; gap: 15px; }
        .navbar nav a { color: white; text-decoration: none; font-weight: 600; font-size: 0.95rem; }
        .navbar nav a:hover { color: #1abc9c; }
        .btn-logout { background: #e74c3c; padding: 5px 12px; border-radius: 4px; }

        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        .details-card { background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); overflow: hidden; }
        
        .place-img-container {
            width: 100%;
            height: 400px;
            background-color: #111;
            background-image: url('<?php echo htmlspecialchars($img_path); ?>');
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
        }

        .place-content { padding: 30px; }
        
        .badge { display: inline-block; background: #1abc9c; color: white; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase; margin-bottom: 10px; }
        h1 { margin: 0 0 10px 0; color: #2c3e50; font-size: 2rem; }
        .meta-info { font-size: 0.95rem; color: #7f8c8d; margin-bottom: 20px; font-weight: 600; }
        p { line-height: 1.7; color: #555; font-size: 1rem; margin-bottom: 25px; }
        
        #map { height: 300px; width: 100%; border-radius: 8px; margin-top: 15px; }
        
        .btn-back { display: inline-block; background: #34495e; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 0.9rem; margin-top: 20px; }
        .btn-back:hover { background: #2c3e50; }
    </style>
</head>
<body>

<div class="navbar">
    <h2>🌿 Explore Galgamuwa</h2>
    <nav>
        <a href="explore.php">Explore Map</a>
        <a href="planner.php">Day Planner</a>
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="admin.php">Admin Portal</a>
        <?php endif; ?>
        <a href="logout.php" class="btn-logout">Logout</a>
    </nav>
</div>

<div class="container">
    <div class="details-card">
        <div class="place-img-container"></div>
        
        <div class="place-content">
            <span class="badge"><?php echo htmlspecialchars($place['category']); ?></span>
            <h1><?php echo htmlspecialchars($place['name']); ?></h1>
            <div class="meta-info">📍 Distance from Galgamuwa: <strong><?php echo htmlspecialchars($place['distance']); ?></strong></div>
            
            <p><?php echo nl2br(htmlspecialchars($place['description'])); ?></p>

            <?php if(!empty($place['latitude']) && !empty($place['longitude'])): ?>
                <h3>Location Map</h3>
                <div id="map"></div>
            <?php endif; ?>

            <a href="explore.php" class="btn-back">&larr; Back to Explore</a>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php if(!empty($place['latitude']) && !empty($place['longitude'])): ?>
<script>
    var lat = <?php echo $place['latitude']; ?>;
    var lng = <?php echo $place['longitude']; ?>;
    
    var map = L.map('map').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker([lat, lng]).addTo(map)
      .bindPopup("<b><?php echo addslashes($place['name']); ?></b><br><?php echo addslashes($place['category']); ?>")
      .openPopup();
</script>
<?php endif; ?>

</body>
</html>