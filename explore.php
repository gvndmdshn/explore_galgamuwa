<?php
session_start();
require_once 'db.php';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$sql = "SELECT * FROM destinations WHERE 1=1";

if (!empty($search)) {
    $safe_search = mysqli_real_escape_string($conn, $search);
    $sql .= " AND name LIKE '%$safe_search%'";
}

if (!empty($category) && $category !== 'All' && $category !== '') {
    $safe_category = mysqli_real_escape_string($conn, $category);
    $sql .= " AND category = '$safe_category'";
}

$result = mysqli_query($conn, $sql);
$destinations = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $destinations[] = $row;
    }
}


$cat_result = mysqli_query($conn, "SELECT DISTINCT category FROM destinations");
$categories = [];
if ($cat_result) {
    while ($cat_row = mysqli_fetch_assoc($cat_result)) {
        if (!empty($cat_row['category'])) {
            $categories[] = $cat_row['category'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Galgamuwa - Local Tourist Information & Day Visit Planning</title>
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background: #eef2f3; color: #333; }
        
        /* Navbar */
        .navbar { background: #2c3e50; color: white; padding: 15px 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .nav-container { display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; flex-wrap: wrap; gap: 10px; }
        .brand-logo { color: white; text-decoration: none; font-size: 1.2rem; font-weight: bold; }
        .nav-links { display: flex; align-items: center; gap: 15px; }
        .nav-links a { color: white; text-decoration: none; font-weight: 600; font-size: 0.95rem; }
        .nav-links a:hover, .nav-links a.active { color: #1abc9c; }
        .btn-logout { background: #e74c3c; padding: 5px 12px; border-radius: 4px; }

        /* Hero Banner Section */
        .hero-section { max-width: 1200px; margin: 20px auto 0 auto; padding: 0 20px; }
        .hero-cover-container { width: 100%; aspect-ratio: 1200 / 400; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .hero-cover-container img { width: 100%; height: 100%; object-fit: cover; display: block; }

        /* Main Layout: Sidebar + Content Area */
        .main-container { display: grid; grid-template-columns: 280px 1fr; gap: 30px; margin: 30px auto; max-width: 1200px; padding: 0 20px; }
        
        /* Sidebar Filter */
        .sidebar { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); height: fit-content; }
        .sidebar h3 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; font-size: 1.1rem; }
        .filter-group { margin-bottom: 15px; }
        .filter-group label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.9rem; color: #555; }
        .filter-group input[type="text"], .filter-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 0.9rem; outline: none; }
        .filter-group input[type="text"]:focus, .filter-group select:focus { border-color: #3498db; }
        
        .filter-buttons { display: flex; gap: 10px; margin-top: 20px; }
        .btn-filter { flex: 1; background: #27ae60; color: white; border: none; padding: 10px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 0.9rem; }
        .btn-filter:hover { background: #219653; }
        .btn-reset { background: #95a5a6; color: white; border: none; padding: 10px 15px; border-radius: 4px; font-weight: bold; text-decoration: none; text-align: center; font-size: 0.9rem; display: inline-block; }
        .btn-reset:hover { background: #7f8c8d; }

        /* Content Area */
        .content-area { display: flex; flex-direction: column; gap: 30px; }
        
        /* Cards Section */
        .cards-section h3 { margin-top: 0; color: #2c3e50; font-size: 1.1rem; margin-bottom: 15px; }
        .card-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; flex-direction: column; transition: transform 0.2s, box-shadow 0.2s; }
        .card:hover { transform: translateY(-3px); box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
        .card-img-box { position: relative; height: 160px; }
        .card img { width: 100%; height: 100%; object-fit: cover; background: #f0f0f0; }
        .card-badge { position: absolute; top: 10px; right: 10px; background: #2c3e50; color: white; padding: 3px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; }
        
        .card-body { padding: 15px; display: flex; flex-direction: column; flex: 1; }
        .card-body h4 { margin: 0 0 6px 0; color: #2c3e50; font-size: 1.05rem; }
        .card-body p { margin: 0 0 12px 0; font-size: 0.85rem; color: #666; flex: 1; }
        
        .card-footer-info { display: flex; justify-content: space-between; align-items: center; font-size: 0.8rem; color: #e74c3c; font-weight: bold; margin-top: auto; }
        .card-btn { background: #3498db; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
        .card-btn:hover { background: #2980b9; }

        /* Map Box */
        .map-box { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .map-box h3 { margin-top: 0; margin-bottom: 15px; color: #2c3e50; font-size: 1.1rem; }
        #map { height: 380px; width: 100%; border-radius: 6px; z-index: 1; }

        @media(max-width: 900px) {
            .main-container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- Navigation Header -->
<header class="navbar">
    <div class="nav-container">
        <a href="index.php" class="brand-logo">🌿 Explore Galgamuwa</a>
        <nav class="nav-links">
            <a href="explore.php" class="active">Explore Map</a>
            <a href="planner.php">Day Planner</a>
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin.php">Admin Portal</a>
            <?php endif; ?>
            <a href="index.php" class="btn-logout">Logout</a>
        </nav>
    </div>
</header>

<!-- Hero Banner Section -->
<section class="hero-section">
    <div class="hero-cover-container">
        <img src="assets/images/cover_image.jpg" alt="Explore Galgamuwa Cover Banner" onerror="this.src='https://via.placeholder.com/1200x400?text=Galgamuwa+Cover+Banner';">
    </div>
</section>

<!-- Main Workspace -->
<div class="main-container">
    
    <!-- Sidebar Filter Controls -->
    <aside class="sidebar">
        <h3>Filter Attractions</h3>
        <form method="GET" action="explore.php">
            <div class="filter-group">
                <label>Search Place</label>
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Type name...">
            </div>
            
            <div class="filter-group">
                <label>Category</label>
                <select name="category">
                    <option value="All">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php if($category === $cat) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-buttons">
                <button type="submit" class="btn-filter">Apply</button>
                <a href="explore.php" class="btn-reset">Reset</a>
            </div>
        </form>
    </aside>

    <!-- Content Area -->
    <div class="content-area">
        
        <!-- Cards Section -->
        <div class="cards-section">
            <h3>Destinations (<?php echo count($destinations); ?> found)</h3>
            <div class="card-grid">
                <?php if (!empty($destinations)): ?>
                    <?php foreach ($destinations as $place): ?>
                        <div class="card">
                            <div class="card-img-box">
                                <?php if(!empty($place['image'])): ?>
                                    <img src="assets/images/places/<?php echo htmlspecialchars($place['image']); ?>" alt="<?php echo htmlspecialchars($place['name']); ?>" onerror="this.src='https://via.placeholder.com/300x160?text=No+Image';">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/300x160?text=No+Image" alt="No Image">
                                <?php endif; ?>
                                <span class="card-badge"><?php echo htmlspecialchars($place['category']); ?></span>
                            </div>
                            <div class="card-body">
                                <h4><?php echo htmlspecialchars($place['name']); ?></h4>
                                <p><?php echo htmlspecialchars(substr($place['description'] ?? '', 0, 80)) . '...'; ?></p>
                                <div class="card-footer-info">
                                    <span>📍 <?php echo htmlspecialchars($place['distance']); ?></span>
                                    <a href="details.php?id=<?php echo $place['id']; ?>" class="card-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #777; background: white; padding: 20px; border-radius: 8px; text-align: center; grid-column: 1 / -1;">No destinations found matching your criteria.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Interactive Location Overview Map -->
        <div class="map-box">
            <h3>Interactive Location Overview</h3>
            <div id="map"></div>
        </div>

    </div>
</div>

<!-- Footer -->
<footer style="text-align: center; padding: 20px; background: #2c3e50; color: white; margin-top: 40px;">
    <p>&copy; 2026 Explore Galgamuwa. Tourism Portal.</p>
</footer>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var map = L.map('map').setView([7.968, 80.169], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var markerGroup = L.featureGroup().addTo(map);

    var destinations = <?php echo json_encode($destinations); ?>;

    destinations.forEach(function(place) {
        var lat = parseFloat(place.latitude);
        var lng = parseFloat(place.longitude);
        
        if (lat !== 0 && lng !== 0 && !isNaN(lat) && !isNaN(lng)) {
            var marker = L.marker([lat, lng]).addTo(markerGroup);
            
            marker.bindPopup(`
                <div style="font-family: Arial; padding: 2px; min-width: 140px;">
                    <h4 style="margin: 0 0 4px 0; color: #2c3e50;">${place.name}</h4>
                    <p style="margin: 0 0 6px 0; font-size: 12px; color: #555;"><b>${place.category}</b><br>Distance: ${place.distance}</p>
                    <a href="details.php?id=${place.id}" style="background: #3498db; color: white; padding: 4px 8px; text-decoration: none; border-radius: 3px; font-size: 11px; font-weight: bold; display: inline-block;">View Details</a>
                </div>
            `);
        }
    });

    if (markerGroup.getLayers().length > 0) {
        map.fitBounds(markerGroup.getBounds().pad(0.15));
    }
</script>

</body>
</html>