<?php
session_start();
require_once 'db.php';

// Admin role check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$users_result = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Portal</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background: #f4f6f7; color: #333; }
        .navbar { background: #2c3e50; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h2 { margin: 0; font-size: 1.3rem; }
        .navbar nav a { color: white; text-decoration: none; margin-left: 15px; font-weight: 600; font-size: 0.9rem; }
        
        .container { max-width: 1100px; margin: 30px auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .header-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h3 { margin: 0; color: #2c3e50; }
        
        .btn-print { background: #3498db; color: white; border: none; padding: 8px 18px; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .btn-print:hover { background: #2980b9; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; font-size: 0.9rem; }
        th { background-color: #f8f9fa; color: #2c3e50; }
        
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; }
        .badge-admin { background: #e74c3c; color: white; }
        .badge-user { background: #2ecc71; color: white; }
        
        .btn-delete { color: #e74c3c; text-decoration: none; font-weight: bold; }
        .btn-delete:hover { text-decoration: underline; }
        .wa-link { color: #25D366; text-decoration: none; font-weight: bold; }

        /* Print Style Sheet */
        @media print {
            .navbar, .btn-print, .action-col { display: none !important; }
            body { background: white; }
            .container { box-shadow: none; margin: 0; width: 100%; max-width: 100%; }
            th, td { border: 1px solid #999; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <h2>🌿 Admin Portal - User Management</h2>
    <nav>
        <a href="admin.php">Destinations Dashboard</a>
        <a href="manage_users.php" style="color: #1abc9c;">Users</a>
        <a href="index.php" style="color: #e74c3c;">Logout</a>
    </nav>
</div>

<div class="container">
    <div class="header-actions">
        <h3>Registered Users List</h3>
        <button onclick="window.print()" class="btn-print">🖨️ Print User Details</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>WhatsApp No</th>
                <th>Role</th>
                <th>Registered Date</th>
                <th class="action-col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($users_result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($users_result)): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td>
                            <?php if(!empty($row['whatsapp_no'])): ?>
                                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $row['whatsapp_no']); ?>" target="_blank" class="wa-link">
                                    💬 <?php echo htmlspecialchars($row['whatsapp_no']); ?>
                                </a>
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?php echo ($row['role'] === 'admin') ? 'badge-admin' : 'badge-user'; ?>">
                                <?php echo $row['role']; ?>
                            </span>
                        </td>
                        <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                        <td class="action-col">
                            <?php if($row['role'] !== 'admin'): ?>
                                <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                            <?php else: ?>
                                <span style="color: #aaa;">Protected</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center;">No users registered yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>