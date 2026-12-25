<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?error=unauthorized");
    exit();
}

require_once 'db.php';

$sql = "SELECT * FROM destinations ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Explore Galgamuwa</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background: #f4f6f7; color: #333; }
        
        /* Navbar */
        .navbar { background: #2c3e50; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.15); flex-wrap: wrap; gap: 10px; }
        .navbar h2 { margin: 0; font-size: 1.4rem; }
        .navbar nav { display: flex; align-items: center; gap: 15px; }
        .navbar nav a { color: white; text-decoration: none; font-weight: 600; font-size: 0.95rem; }
        .navbar nav a:hover, .navbar nav a.active { color: #1abc9c; }
        .btn-logout { background: #e74c3c; padding: 5px 12px; border-radius: 4px; }

        /* Container */
        .container { max-width: 1300px; margin: 30px auto; padding: 0 20px; }
        
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        .admin-header h3 { margin: 0; color: #2c3e50; font-size: 1.3rem; }
        
        .btn-add { background: #27ae60; color: white; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 0.9rem; transition: background 0.2s; }
        .btn-add:hover { background: #219653; }

        /* Table Design */
        .table-card { background: white; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; min-width: 700px; }
        th, td { padding: 12px 15px; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        th { background: #2c3e50; color: white; font-weight: 600; }
        tr:hover { background: #f9f9f9; }
        
        .badge { display: inline-block; background: #e74c3c; color: white; padding: 3px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; }
        
        /* Action Buttons */
        .btn-edit { background: #f39c12; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem; font-weight: bold; margin-right: 5px; }
        .btn-edit:hover { background: #d68910; }
        
        .btn-delete { background: #c0392b; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.8rem; font-weight: bold; }
        .btn-delete:hover { background: #a93226; }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h2>🌿 Explore Galgamuwa [Admin]</h2>
    <nav>
        <a href="explore.php">Home</a>
        <a href="planner.php">Day Planner</a>
        <a href="admin.php" class="active">Admin Portal</a>
        <a href="manage_users.php">Users Management</a>
        <a href="index.php" class="btn-logout">Logout</a>
    </nav>
</div>

<div class="container">
    <div class="admin-header">
        <h3>Manage Destinations</h3>
        <a href="add.php" class="btn-add">+ Add New Destination</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Distance</th>
                    <th>Coordinates (Lat, Lng)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result && mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                            <td><span class="badge"><?php echo htmlspecialchars($row['category']); ?></span></td>
                            <td><?php echo htmlspecialchars($row['distance']); ?></td>
                            <td><?php echo $row['latitude'] . ', ' . $row['longitude']; ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this destination?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #777; padding: 20px;">No destinations found in database.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>