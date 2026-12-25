<?php
require_once 'db.php';
$sql = "SELECT * FROM destinations ORDER BY category, name ASC";
$result = mysqli_query($conn, $sql);
$destinations = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $destinations[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Day Planner - Explore Galgamuwa</title>
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background: #eef2f3; color: #333; }
        
        /* Navbar */
        .navbar { background: #2c3e50; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .navbar h2 { margin: 0; font-size: 1.4rem; letter-spacing: 0.5px; }
        .navbar nav a { color: white; text-decoration: none; margin-left: 20px; font-weight: 600; font-size: 0.95rem; }
        .navbar nav a:hover, .navbar nav a.active { color: #1abc9c; }

        /* Main Container Layout */
        .main-container { display: flex; max-width: 1400px; margin: 20px auto; gap: 20px; padding: 0 20px; min-height: calc(100vh - 110px); }
        
        /* Left Column: Place Selector List */
        .place-selector { width: 450px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); height: fit-content; max-height: calc(100vh - 140px); overflow-y: auto; }
        .place-selector h3 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; font-size: 1.1rem; }
        
        .place-item { display: flex; align-items: center; gap: 12px; padding: 10px; border: 1px solid #eee; border-radius: 8px; margin-bottom: 10px; transition: background 0.2s; cursor: pointer; }
        .place-item:hover { background: #f9f9f9; }
        .place-item input[type="checkbox"] { width: 18px; height: 18px; cursor: pointer; accent-color: #27ae60; }
        .place-info { flex: 1; }
        .place-info h4 { margin: 0 0 4px 0; font-size: 0.95rem; color: #2c3e50; }
        .place-info p { margin: 0; font-size: 0.8rem; color: #666; }
        .badge-sm { display: inline-block; background: #e74c3c; color: white; padding: 2px 6px; border-radius: 3px; font-size: 0.65rem; font-weight: bold; text-transform: uppercase; }

        /* Right Column: Planner Summary & Map */
        .planner-content { flex: 1; display: flex; flex-direction: column; gap: 20px; }
        
        /* Summary Box */
        .summary-card { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .summary-card h3 { margin-top: 0; color: #2c3e50; font-size: 1.1rem; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; display: flex; justify-content: space-between; align-items: center; }
        
        .selected-list { list-style: none; padding: 0; margin: 15px 0; }
        .selected-list li { display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; background: #f8f9fa; border-radius: 6px; margin-bottom: 8px; font-size: 0.9rem; }
        .selected-list li .remove-btn { color: #e74c3c; cursor: pointer; font-weight: bold; border: none; background: none; font-size: 1rem; }
        
        .planner-stats { display: flex; gap: 20px; background: #e8f8f5; padding: 12px 15px; border-radius: 8px; border: 1px solid #a3e4d7; font-size: 0.9rem; font-weight: bold; color: #16a085; }

        .btn-print { background: #27ae60; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 0.85rem; }
        .btn-print:hover { background: #219653; }

        /* Map Box */
        .map-box { background: white; border-radius: 10px; padding: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .map-box h3 { margin-top: 0; margin-bottom: 10px; color: #2c3e50; font-size: 1rem; }
        #map { height: 350px; width: 100%; border-radius: 8px; }

        @media(max-width: 900px) {
            .main-container { flex-direction: column; }
            .place-selector { width: 100%; max-height: 350px; }
        }

        /* Print Specific Styles */
        /* Print Specific Styles */
        @media print {
            .navbar, .place-selector, .btn-print, .selected-list .remove-btn { display: none !important; }
            .main-container { display: block !important; width: 100% !important; margin: 0 !important; padding: 0 !important; }
            .planner-content { width: 100% !important; }
            .summary-card, .map-box { box-shadow: none !important; border: 1px solid #ccc !important; page-break-inside: avoid; }
            #map { height: 350px !important; width: 100% !important; display: block !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h2>🌿 Explore Galgamuwa</h2>
    <nav>
        <a href="explore.php">Home</a>
        <a href="planner.php" class="active">Day Planner</a>
        <a href="admin.php">Admin Portal</a>
    </nav>
</div>

<div class="main-container">
    <!-- Left Column: Place List with Checkboxes -->
    <div class="place-selector">
        <h3>Select Attractions for Day Plan</h3>
        <?php if(!empty($destinations)): ?>
            <?php foreach($destinations as $place): ?>
                <label class="place-item">
                    <input type="checkbox" 
                           class="place-checkbox" 
                           data-id="<?php echo $place['id']; ?>"
                           data-name="<?php echo htmlspecialchars($place['name']); ?>"
                           data-category="<?php echo htmlspecialchars($place['category']); ?>"
                           data-distance="<?php echo htmlspecialchars($place['distance']); ?>"
                           data-lat="<?php echo floatval($place['latitude']); ?>"
                           data-lng="<?php echo floatval($place['longitude']); ?>"
                           onchange="updateDayPlan()">
                    <div class="place-info">
                        <h4><?php echo htmlspecialchars($place['name']); ?></h4>
                        <p><span class="badge-sm"><?php echo htmlspecialchars($place['category']); ?></span> • Distance: <?php echo htmlspecialchars($place['distance']); ?></p>
                    </div>
                </label>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: #777;">No destinations available to select.</p>
        <?php endif; ?>
    </div>

    <!-- Right Column: Itinerary Summary & Interactive Map -->
    <div class="planner-content">
        <!-- Summary Card -->
        <div class="summary-card">
            <h3>
                <span>📅 Your Customized Day Itinerary</span>
                <button class="btn-print" onclick="printItinerary()">Print / Save Plan</button>
            </h3>
            
            <ul class="selected-list" id="selectedList">
                <li style="color: #777; justify-content: center; background: none;">Please check boxes on the left to add places to your day plan.</li>
            </ul>

            <div class="planner-stats">
                <span id="statCount">Total Selected: 0 Places</span>
            </div>
        </div>

        <!-- Map Box -->
        <div class="map-box">
            <h3>Itinerary Map View</h3>
            <div id="map"></div>
        </div>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // 1. Map Initialization
    var map = L.map('map').setView([8.0167, 80.2833], 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var markerGroup = L.featureGroup().addTo(map);

    // Default Galgamuwa Town Center Marker
    var centerMarker = L.circleMarker([8.0167, 80.2833], {
        radius: 8,
        fillColor: "#e74c3c",
        color: "#fff",
        weight: 2,
        fillOpacity: 0.9
    }).addTo(map).bindPopup("<b>Galgamuwa Town Center</b><br>Starting Point");

    // 2. Dynamic Update Function when checkboxes are selected
    function updateDayPlan() {
        var checkboxes = document.querySelectorAll('.place-checkbox:checked');
        var selectedList = document.getElementById('selectedList');
        var statCount = document.getElementById('statCount');

        // Clear existing map markers and list
        markerGroup.clearLayers();
        selectedList.innerHTML = '';

        if (checkboxes.length === 0) {
            selectedList.innerHTML = '<li style="color: #777; justify-content: center; background: none;">Please check boxes on the left to add places to your day plan.</li>';
            statCount.innerText = 'Total Selected: 0 Places';
            map.setView([8.0167, 80.2833], 11);
            return;
        }

        var count = 0;

        checkboxes.forEach(function(cb) {
            count++;
            var name = cb.getAttribute('data-name');
            var category = cb.getAttribute('data-category');
            var distance = cb.getAttribute('data-distance');
            var lat = parseFloat(cb.getAttribute('data-lat'));
            var lng = parseFloat(cb.getAttribute('data-lng'));

            // Add to UI List
            var li = document.createElement('li');
            li.innerHTML = `
                <div>
                    <strong>${count}. ${name}</strong> <small style="color:#777;">(${category})</small>
                </div>
                <div>
                    <span style="font-size:0.8rem; background:#ddd; padding:2px 6px; border-radius:3px; margin-right:8px;">${distance}</span>
                    <button class="remove-btn" onclick="uncheckPlace('${cb.getAttribute('data-id')}')">&times;</button>
                </div>
            `;
            selectedList.appendChild(li);

            // Add Marker to Map
            if (lat !== 0 && lng !== 0) {
                var marker = L.circleMarker([lat, lng], {
                    radius: 8,
                    fillColor: "#27ae60",
                    color: "#fff",
                    weight: 2,
                    fillOpacity: 0.9
                }).addTo(markerGroup);
                
                marker.bindPopup(`<b>${name}</b><br>${category}<br>Distance: ${distance}`);
            }
        });

        // Update Stats
        statCount.innerText = `Total Selected: ${count} Place(s)`;

        // Adjust Map Bounds to fit selected markers
        if (markerGroup.getLayers().length > 0) {
            map.fitBounds(markerGroup.getBounds().pad(0.2));
        }
    }

    // Helper to uncheck place from list button
    function uncheckPlace(id) {
        var cb = document.querySelector(`.place-checkbox[data-id="${id}"]`);
        if (cb) {
            cb.checked = false;
            updateDayPlan();
        }
    }

    // Helper to uncheck place from list button
    function uncheckPlace(id) {
        var cb = document.querySelector(`.place-checkbox[data-id="${id}"]`);
        if (cb) {
            cb.checked = false;
            updateDayPlan();
        }
    }
    
    function printItinerary() {
        map.invalidateSize(); // Map size eka refresh kirima
        setTimeout(function() {
            window.print();
        }, 400);
    }
</script>

</body>
</html>