<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Explore Galgamuwa</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), url('assets/images/home_page.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        @media (max-width: 768px) {
            body {
                background: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), url('assets/images/home_page_mobile.jpeg');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                background-attachment: fixed;
            }
        }

        /* Navbar */
        .navbar { 
            background: rgba(44, 62, 80, 0.85); 
            padding: 15px 30px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.3); 
        }
        .navbar h2 { margin: 0; font-size: 1.4rem; color: #fff; }
        .navbar nav a { color: white; text-decoration: none; margin-left: 20px; font-weight: 600; font-size: 0.9rem; }
        .navbar nav a:hover { color: #1abc9c; }
        .btn-login-nav { background: #e74c3c; padding: 6px 15px; border-radius: 4px; }

        /* Hero Content */
        .hero-container {
            max-width: 900px;
            margin: auto;
            text-align: center;
            padding: 40px 20px;
        }
        .hero-container h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #fff;
            text-shadow: 0 2px 5px rgba(0,0,0,0.5);
        }
        .hero-container p {
            font-size: 1.15rem;
            margin-bottom: 30px;
            color: #e0e0e0;
            line-height: 1.6;
            text-shadow: 0 1px 3px rgba(0,0,0,0.5);
        }
        .btn-explore {
            display: inline-block;
            background: #27ae60;
            color: white;
            padding: 14px 35px;
            font-size: 1.1rem;
            font-weight: bold;
            text-decoration: none;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            transition: background 0.2s, transform 0.2s;
        }
        .btn-explore:hover {
            background: #219653;
            transform: translateY(-2px);
        }

        /* Features Section */
        .features-grid {
            max-width: 1100px;
            margin: 0 auto 40px auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 0 20px;
        }
        @media (max-width: 768px) {
            .features-grid { grid-template-columns: 1fr; }
            .hero-container h1 { font-size: 2.2rem; }
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .feature-card h3 { margin-top: 0; color: #2c3e50; font-size: 1.1rem; }
        .feature-card p { font-size: 0.85rem; color: #666; margin-bottom: 0; }

        /* Footer */
        .footer {
            text-align: center;
            padding: 15px;
            background: rgba(44, 62, 80, 0.9);
            font-size: 0.85rem;
            color: #ccc;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h2>🌿 Explore Galgamuwa</h2>
    <nav>
        <a href="login.php" class="btn-login-nav">Login / Register</a>
    </nav>
</div>

<!-- Hero Section -->
<div class="hero-container">
    <h1>Discover the Heart of Galgamuwa</h1>
    <p>Your ultimate digital companion to explore ancient historical heritages, serene lakes, cultural landmarks, and local tastes within a 25 km radius.</p>
    <a href="login.php" class="btn-explore">Explore Galgamuwa &rarr;</a>
</div>

<!-- Features Section -->
<div class="features-grid">
    <div class="feature-card">
        <h3>📍 Interactive Maps</h3>
        <p>Real-time geospatial mapping powered by Leaflet.js to navigate local destinations effortlessly.</p>
    </div>
    <div class="feature-card">
        <h3>🗓️ Custom Day Planner</h3>
        <p>Plan your daily visits, check distances, and print your customized travel itinerary instantly.</p>
    </div>
    <div class="feature-card">
        <h3>🔒 Admin Portal</h3>
        <p>Manage destinations, categories, and coordinates smoothly with secure CRUD operations.</p>
    </div>
</div>

<!-- Footer -->
<div class="footer">
    &copy; 2026 Explore Galgamuwa Tourism Portal. All Rights Reserved.
</div>

</body>
</html>