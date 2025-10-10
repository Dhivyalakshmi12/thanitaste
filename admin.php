<?php
include('connect.php');
// Handle delete user
if (isset($_POST['dlt_user_id'])) {
    $id = intval($_POST['dlt_user_id']);
    mysqli_query($con, "DELETE FROM users WHERE id=$id");
    echo "<script>location.href=window.location.href;</script>";
    exit();
}
// Handle delete order
if (isset($_POST['dlt_order_id'])) {
    $id = intval($_POST['dlt_order_id']);
    mysqli_query($con, "DELETE FROM orders WHERE id=$id");
    echo "<script>location.href=window.location.href;</script>";
    exit();
}
// Fetch users
$users = mysqli_query($con, "SELECT * FROM users");
// Fetch orders (assuming table name is 'orders')
$orders = mysqli_query($con, "SELECT * FROM orders");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ThaniTaste</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #f4f7fa;
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 230px;
            background: linear-gradient(160deg, #1a237e 80%, #1976d2 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            padding: 0;
            box-shadow: 2px 0 16px rgba(33, 150, 243, 0.08);
            z-index: 2;
        }

        .admin-sidebar-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 32px 18px 18px 18px;
            border-bottom: 1px solid #283593;
        }

        .admin-sidebar-header img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
        }

        .admin-sidebar-header .admin-name {
            font-size: 1.1rem;
            font-weight: bold;
            color: #fff;
        }

        .admin-sidebar-header .admin-status {
            font-size: 0.95rem;
            color: #4fc3f7;
            margin-top: 2px;
        }

        .admin-menu {
            flex: 1 1 0%;
            padding: 24px 0 0 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .admin-menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            font-size: 1.08rem;
            padding: 12px 28px 12px 28px;
            border-left: 4px solid transparent;
            transition: background 0.18s, border 0.18s, color 0.18s;
            border-radius: 0 18px 18px 0;
            font-weight: 500;
        }

        .admin-menu-link.active,
        .admin-menu-link:hover {
            background: #283593;
            border-left: 4px solid #ff9800;
            color: #ffd180;
        }

        .admin-sidebar-footer {
            padding: 18px 0 18px 0;
            text-align: center;
            font-size: 0.98rem;
            color: #90caf9;
            border-top: 1px solid #283593;
        }

        .admin-main {
            flex: 1 1 0%;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .admin-topbar {
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 32px 18px 32px;
            box-shadow: 0 2px 12px rgba(33, 150, 243, 0.07);
            border-bottom: 1px solid #e3f2fd;
            z-index: 1;
        }

        .admin-topbar .admin-logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #1976d2;
            letter-spacing: 2px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .admin-topbar .admin-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-topbar .admin-user img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #1976d2;
        }

        .admin-topbar .admin-user-name {
            font-weight: 600;
            color: #1976d2;
        }

        .admin-dashboard-content {
            padding: 36px 32px 32px 32px;
            background: #f4f7fa;
            min-height: 100vh;
        }

        .admin-dashboard-cards {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
            margin-bottom: 32px;
        }

        .admin-dashboard-card {
            flex: 1 1 180px;
            min-width: 180px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 10px rgba(33, 150, 243, 0.10);
            padding: 28px 18px 18px 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 8px;
            position: relative;
        }

        .admin-dashboard-card .admin-card-icon {
            font-size: 2.2rem;
            margin-bottom: 8px;
        }

        .admin-dashboard-card .admin-card-label {
            color: #1976d2;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .admin-dashboard-card .admin-card-value {
            font-size: 1.7rem;
            font-weight: bold;
            color: #ff9800;
        }

        .admin-dashboard-card .admin-card-desc {
            color: #888;
            font-size: 0.98rem;
        }

        .admin-dashboard-socials {
            display: flex;
            gap: 18px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }

        .admin-dashboard-social {
            flex: 1 1 120px;
            min-width: 120px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(33, 150, 243, 0.10);
            padding: 18px 10px 10px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 4px;
        }

        .admin-dashboard-social .admin-social-icon {
            font-size: 2rem;
            margin-bottom: 4px;
        }

        .admin-dashboard-social .admin-social-label {
            color: #1976d2;
            font-size: 1.05rem;
            font-weight: 600;
        }

        .admin-dashboard-social .admin-social-value {
            font-size: 1.2rem;
            font-weight: bold;
            color: #ff9800;
        }

        .admin-dashboard-social .admin-social-desc {
            color: #888;
            font-size: 0.95rem;
        }

        .admin-logout-btn {
            background: linear-gradient(90deg, #ff9800 60%, #ffd180 100%);
            color: #fff;
            font-size: 1.1rem;
            font-weight: bold;
            padding: 12px 32px;
            border: none;
            border-radius: 24px;
            box-shadow: 0 4px 24px rgba(255, 152, 0, 0.18);
            cursor: pointer;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
            letter-spacing: 1px;
            margin: 0 auto;
            display: block;
            margin-top: 32px;
        }

        .admin-logout-btn:hover {
            background: linear-gradient(90deg, #ffa726 60%, #ffb74d 100%);
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 8px 32px rgba(255, 152, 0, 0.28);
        }

        @media (max-width: 900px) {
            .admin-layout {
                flex-direction: column;
            }

            .admin-sidebar {
                width: 100vw;
                flex-direction: row;
                height: auto;
            }

            .admin-main {
                width: 100vw;
            }

            .admin-dashboard-cards,
            .admin-dashboard-socials {
                flex-direction: column;
                gap: 18px;
            }
        }

        @media (max-width: 600px) {
            .admin-dashboard-content {
                padding: 12px 2vw 12px 2vw;
            }

            .admin-topbar {
                padding: 10px 8px;
            }
        }
    </style>
</head>

<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <img src="images/logo.png" alt="Admin Profile">
                <div>
                    <div class="admin-name">Admin</div>
                    <div class="admin-status">● Online</div>
                </div>
            </div>
            <nav class="admin-menu">
                <a href="#" class="admin-menu-link active" id="dashboard-link">&#128200; Dashboard</a>
                <a href="#" class="admin-menu-link" id="users-link">&#128101; Users</a>
                <a href="#" class="admin-menu-link" id="orders-link">&#128179; Orders</a>
                <a href="#" class="admin-menu-link">&#10010;/&#10006; Add/Dlt Item</a>
                <a href="login.php" class="admin-menu-link">&#xf08b;Logout</a>
            </nav>
            <div class="admin-sidebar-footer">&copy; 2025 ThaniTaste</div>
        </aside>
        <main class="admin-main">
            <div class="admin-topbar">
                <div class="admin-logo"><img src="images/logo.png" alt="Logo"
                        style="height:32px;width:32px;vertical-align:middle;"> ThaniTaste Admin</div>
                <div class="admin-user">
                    <span class="admin-user-name">Admin</span>
                    <img src="images/logo.png" alt="Admin Profile">
                </div>
            </div>
            <div class="admin-dashboard-content">
                <div id="dashboard-section">
                    <div class="admin-dashboard-cards">
                        <div class="admin-dashboard-card">
                            <div class="admin-card-icon">&#128100;</div>
                            <div class="admin-card-label">Users</div>
                            <div class="admin-card-value" id="admin-users">0</div>
                            <div class="admin-card-desc">Registered users</div>
                        </div>
                        <div class="admin-dashboard-card">
                            <div class="admin-card-icon">&#128179;</div>
                            <div class="admin-card-label">Orders</div>
                            <div class="admin-card-value" id="admin-orders">0</div>
                            <div class="admin-card-desc">Total orders</div>
                        </div>
                        <div class="admin-dashboard-card">
                            <div class="admin-card-icon">&#128172;</div>
                            <div class="admin-card-label">Comments</div>
                            <div class="admin-card-value" id="admin-comments">0</div>
                            <div class="admin-card-desc">User comments</div>
                        </div>
                        <div class="admin-dashboard-card">
                            <div class="admin-card-icon">&#128202;</div>
                            <div class="admin-card-label">Site Visits</div>
                            <div class="admin-card-value" id="admin-visits">0</div>
                            <div class="admin-card-desc">Total visits</div>
                        </div>
                    </div>
                    <div style="margin-bottom:32px;">
                        <h3 style="color:#1976d2;margin-bottom:10px;">Recent Activity</h3>
                        <ul style="list-style:none;padding:0;color:#1976d2;font-size:1.08rem;">
                            <li>Order #ORD123456 paid</li>
                            <li>Comment approved</li>
                            <li>Order #ORD123457 submitted</li>
                        </ul>
                    </div>
                </div>
                <div id="users-section" style="display:none;">
                    <h2 style="color:#1976d2;">Users Table</h2>
                    <table style="width:100%;background:#fff;border-radius:12px;box-shadow:0 2px 10px rgba(33,150,243,0.10);margin-bottom:32px;">
                        <tr style="background:#e3f2fd;color:#1976d2;font-weight:bold;">
                            <th>ID</th><th>Name</th><th>Email</th><th>Action</th>
                        </tr>
                        <?php while($row = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><form method="post" style="display:inline;"><input type="hidden" name="dlt_user_id" value="<?php echo $row['id']; ?>"><button type="submit" style="color:#fff;background:#d32f2f;border:none;padding:6px 14px;border-radius:6px;cursor:pointer;">Delete</button></form></td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
                <div id="orders-section" style="display:none;">
                    <h2 style="color:#1976d2;">Orders Table</h2>
                    <table style="width:100%;background:#fff;border-radius:12px;box-shadow:0 2px 10px rgba(33,150,243,0.10);margin-bottom:32px;">
                        <tr style="background:#e3f2fd;color:#1976d2;font-weight:bold;">
                            <th>ID</th><th>Order ID</th><th>Name</th><th>Address</th><th>Quantity</th><th>Action</th>
                        </tr>
                        <?php while($row = mysqli_fetch_assoc($orders)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['orderid']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['address']; ?></td>
                            <td><?php echo $row['quantity']; ?></td>
                            <td><form method="post" style="display:inline;"><input type="hidden" name="dlt_order_id" value="<?php echo $row['id']; ?>"><button type="submit" style="color:#fff;background:#d32f2f;border:none;padding:6px 14px;border-radius:6px;cursor:pointer;">Delete</button></form></td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <script>
        // Dummy stats for demo
        document.getElementById('admin-users').textContent = document.querySelectorAll('#users-section table tr').length-1;
        document.getElementById('admin-orders').textContent = document.querySelectorAll('#orders-section table tr').length-1;
        document.getElementById('admin-comments').textContent = '18';
        document.getElementById('admin-visits').textContent = '1,234';
        // Sidebar navigation
        document.getElementById('dashboard-link').onclick = function() {
            document.getElementById('dashboard-section').style.display = '';
            document.getElementById('users-section').style.display = 'none';
            document.getElementById('orders-section').style.display = 'none';
            setActive(this);
            return false;
        };
        document.getElementById('users-link').onclick = function() {
            document.getElementById('dashboard-section').style.display = 'none';
            document.getElementById('users-section').style.display = '';
            document.getElementById('orders-section').style.display = 'none';
            setActive(this);
            return false;
        };
        document.getElementById('orders-link').onclick = function() {
            document.getElementById('dashboard-section').style.display = 'none';
            document.getElementById('users-section').style.display = 'none';
            document.getElementById('orders-section').style.display = '';
            setActive(this);
            return false;
        };
        function setActive(link) {
            document.querySelectorAll('.admin-menu-link').forEach(function(l) { l.classList.remove('active'); });
            link.classList.add('active');
        }
    </script>
</body>

</html>