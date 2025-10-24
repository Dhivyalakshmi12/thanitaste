<?php
include __DIR__ . '/connect.php';

// Handle delete request for users
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'delete_user' && !empty($_POST['user_email'])) {
        // Use email as identifier since the users table doesn't have an `id` column
        $email = mysqli_real_escape_string($con, $_POST['user_email']);
        mysqli_query($con, "DELETE FROM users WHERE email='$email'");
        header('Location: admin.php?view=users');
        exit;
    }

    // handle order deletion
    if ($action === 'delete_order' && !empty($_POST['order_id'])) {
        $oid = mysqli_real_escape_string($con, $_POST['order_id']);
        mysqli_query($con, "DELETE FROM orders WHERE id='$oid'");
        header('Location: admin.php?view=orders');
        exit;
    }

    // handle feedback deletion (use id)
    if ($action === 'delete_feedback' && !empty($_POST['name'])) {
        $fid = mysqli_real_escape_string($con, $_POST['name']);
        mysqli_query($con, "DELETE FROM feedback WHERE name='$fid'");
        header('Location: admin.php?view=feedback');
        exit;
    }
}

$view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin - ThaniTaste</title>
    <style>
        /* Minimal admin styles */
        :root{--accent:#1976d2;--accent-2:#ff9800}
        body{font-family:Segoe UI,Arial,sans-serif;margin:0;background:#f4f7fa;color:#222}
        .layout{display:flex;min-height:100vh}
        .sidebar{width:220px;background:linear-gradient(160deg,#1a237e 80%,var(--accent) 100%);color:#fff;padding:18px 0;box-shadow:2px 0 12px rgba(0,0,0,.06)}
        .sidebar .logo{display:flex;align-items:center;gap:12px;padding:12px 18px}
        .sidebar .logo img{width:38px;height:38px;border-radius:6px}
        .menu{display:flex;flex-direction:column;padding:8px}
        .menu a{color:#fff;text-decoration:none;padding:10px 18px;border-left:4px solid transparent;margin:4px 8px;border-radius:0 12px 12px 0}
        .menu a.active,.menu a:hover{background:#283593;border-left-color:var(--accent-2);color:#fff}
        .main{flex:1;display:flex;flex-direction:column}
        .topbar{background:#fff;padding:12px 20px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #e6eef9}
        .content{padding:28px}
        table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden}
        th,td{padding:12px 14px;border-bottom:1px solid #f0f4fb;text-align:left}
        th{background:#f7fbff;color:var(--accent);font-weight:600}
        .btn{display:inline-block;padding:8px 12px;background:var(--accent-2);color:#fff;border-radius:6px;text-decoration:none;border:0;cursor:pointer}
        .btn.ghost{background:transparent;color:var(--accent);border:1px solid #e6f0ff}
        .small{font-size:.9rem;color:#666}
        .note{margin:14px 0;color:#666}
        @media(max-width:800px){.layout{flex-direction:column}.sidebar{width:100%;display:flex;overflow:auto}}
    </style>
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="logo">
                <img src="images/logo.png" alt="logo">
                <div>
                    <div style="font-weight:700">ThaniTaste</div>
                    <div class="small">Admin Panel</div>
                </div>
            </div>
            <nav class="menu">
                <a href="admin.php?view=dashboard" class="<?php echo ($view=='dashboard')? 'active':''; ?>">Dashboard</a>
                <a href="admin.php?view=users" onclick="window.location.href='admin.php?view=users'; return false;" class="<?php echo ($view=='users')? 'active':''; ?>">Users</a>
                <a href="admin.php?view=orders" class="<?php echo ($view=='orders')? 'active':''; ?>">Orders</a>
                <a href="admin.php?view=feedback" class="<?php echo ($view=='feedback')? 'active':''; ?>">Feedback</a>
                <a href="login.php" style="margin-top:8px">Logout</a>
            </nav>
            <div style="padding:12px 18px;color:#b3d7ff;font-size:.95rem">&copy; <?php echo date('Y'); ?> ThaniTaste</div>
        </aside>

        <main class="main">
            <header class="topbar">
                <div style="font-weight:700;color:var(--accent)">Admin Dashboard</div>
                <div class="small">Manage users, orders and feedback</div>
            </header>

            <section class="content">
                <?php if ($view === 'dashboard'): ?>
                    <h2>Overview</h2>
                    <div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:12px">
                        <div style="background:#fff;padding:18px;border-radius:10px;box-shadow:0 4px 18px rgba(0,0,0,.03);min-width:220px;display:flex;align-items:center;gap:12px">
                            <div style="width:76px;height:76px;background:linear-gradient(180deg, #99ccff,#fff);border-radius:10px;display:flex;align-items:center;justify-content:center">
                                <!-- users icon -->
                                <svg width="35" height="35" viewBox="0 0 24 24" fill="none" color=#F08080	 xmlns="http://www.w3.org/2000/svg"><path d="M16 11c1.657 0 3-1.567 3-3.5S17.657 4 16 4s-3 1.567-3 3.5S14.343 11 16 11zM8 11c1.657 0 3-1.567 3-3.5S9.657 4 8 4 5 5.567 5 7.5 6.343 11 8 11z" stroke="#1976d2" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M2 20c0-2.5 3.582-4.5 8-4.5s8 2 8 4.5" stroke="#1976d2" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                            <div>
                                <div class="small">Registered users</div>
                                <div style="font-size:20px;font-weight:700;color:var(--accent)">
                                    <?php
                                    $countUsers = 0;
                                    $r = mysqli_query($con, "SELECT COUNT(*) AS c FROM users");
                                    if ($r) { $row = mysqli_fetch_assoc($r); $countUsers = intval($row['c']); }
                                    echo $countUsers;
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div style="background:#fff;padding:18px;border-radius:10px;box-shadow:0 4px 18px rgba(0,0,0,.03);min-width:220px;display:flex;align-items:center;gap:12px">
                            <div style="width:56px;height:56px;background:linear-gradient(180deg,#ffb380,#fff);border-radius:10px;display:flex;align-items:center;justify-content:center">
                                <!-- orders icon -->
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 7h18M7 7v12a1 1 0 001 1h8a1 1 0 001-1V7" stroke="#ff9800" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 3v4M8 3v4" stroke="#ff9800" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                            <div>
                                <div class="small">Orders</div>
                                <div style="font-size:20px;font-weight:700;color:var(--accent)">
                                    <?php
                                    $countOrders = 0;
                                    $ro = mysqli_query($con, "SELECT COUNT(*) AS c FROM orders");
                                    if ($ro) { $rowo = mysqli_fetch_assoc($ro); $countOrders = intval($rowo['c']); }
                                    echo $countOrders;
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div style="background:#fff;padding:18px;border-radius:10px;box-shadow:0 4px 18px rgba(0,0,0,.03);min-width:220px;display:flex;align-items:center;gap:12px">
                            <div style="width:56px;height:56px;background:linear-gradient(180deg,#df9fbf,#fff);border-radius:10px;display:flex;align-items:center;justify-content:center">
                                <!-- feedback icon -->
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" stroke="#8e24aa" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                            <div>
                                <div class="small">Feedback</div>
                                <div style="font-size:20px;font-weight:700;color:var(--accent)">
                                    <?php
                                    $countFeedback = 0;
                                    $rf = @mysqli_query($con, "SELECT COUNT(*) AS c FROM feedback");
                                    if ($rf) { $rowf = mysqli_fetch_assoc($rf); $countFeedback = intval($rowf['c']); }
                                    echo $countFeedback;
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php elseif ($view === 'users'): ?>
                    <h2>Registered Users</h2>
                    <?php
                    // Select name and email (table uses these columns)
                    $sql = "SELECT name, email FROM users ORDER BY name DESC";
                    $res = mysqli_query($con, $sql);
                    if ($res && mysqli_num_rows($res) > 0): ?>
                        <table>
                            <thead>
                                <tr><th>Name</th><th>Email</th><th style="width:160px">Action</th></tr>
                            </thead>
                            <tbody>
                            <?php while ($u = mysqli_fetch_assoc($res)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($u['name']); ?></td>
                                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td>
                                        <form method="post" onsubmit="return confirm('Delete user <?php echo addslashes(htmlspecialchars($u['name'])); ?>?');" style="display:inline">
                                            <input type="hidden" name="action" value="delete_user">
                                            <input type="hidden" name="user_email" value="<?php echo htmlspecialchars($u['email']); ?>">
                                            <button type="submit" class="btn">Delete</button>
                                        </form>
                                        <a class="btn ghost" href="mailto:<?php echo htmlspecialchars($u['email']); ?>">Email</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>No users found in the database.</p>
                    <?php endif; ?>

                <!-- for orders-->
                <?php elseif ($view === 'orders'): ?>
                    <h2>Orders</h2>
                    <?php
                    $orders_sql = "SELECT id, name, email, contact, address FROM orders ORDER BY id DESC";
                    $orders_res = mysqli_query($con, $orders_sql);

                    if ($orders_res === false):
                        echo '<p class="small" style="color:#b71c1c">Query failed: ' . htmlspecialchars(mysqli_error($con)) . '</p>';
                    elseif (mysqli_num_rows($orders_res) > 0):
                    ?>
                        <table>
                            <thead>
                                <tr><th>Order ID</th><th>Name</th><th>Email</th><th>Contact</th><th>Address</th><th style="width:140px">Action</th></tr>
                            </thead>
                            <tbody>
                            <?php while ($o = mysqli_fetch_assoc($orders_res)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($o['id']); ?></td>
                                    <td><?php echo htmlspecialchars($o['name']); ?></td>
                                    <td><?php echo htmlspecialchars($o['email']); ?></td>
                                    <td><?php echo htmlspecialchars($o['contact']); ?></td>
                                    <td><?php echo htmlspecialchars($o['address']); ?></td>
                                    <td>
                                        <form method="post" onsubmit="return confirm('Delete order <?php echo addslashes(htmlspecialchars($o['id'])); ?>?');" style="display:inline">
                                            <input type="hidden" name="action" value="delete_order">
                                            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($o['id']); ?>">
                                            <button type="submit" class="btn">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="small">No orders found.</p>
                    <?php endif; ?>

                <!-- for feedback -->
                <?php elseif ($view === 'feedback'): ?>
                    <h2>Feedback</h2>
                    <?php
                    $feedback_sql = "SELECT  name, email, message FROM feedback ORDER BY name DESC";
                    $feedback_res = mysqli_query($con, $feedback_sql);

                    if ($feedback_res === false):
                        echo '<p class="small" style="color:#b71c1c">Query failed: ' . htmlspecialchars(mysqli_error($con)) . '</p>';
                    elseif (mysqli_num_rows($feedback_res) > 0):
                    ?>
                        <table>
                            <thead>
                                <tr><th>Name</th><th>Email</th><th>Message</th><th style="width:140px">Action</th></tr>
                            </thead>
                            <tbody>
                            <?php while ($f = mysqli_fetch_assoc($feedback_res)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($f['name']); ?></td>
                                    <td><?php echo htmlspecialchars($f['email']); ?></td>
                                    <td><?php echo nl2br(htmlspecialchars($f['message'])); ?></td>
                                    <td>
                                        <form method="post" onsubmit="return confirm('Delete feedback from <?php echo addslashes(htmlspecialchars($f['name'])); ?>?');" style="display:inline">
                                            <input type="hidden" name="action" value="delete_feedback">
                                            <input type="hidden" name="name" value="<?php echo htmlspecialchars($f['name']); ?>">
                                            <button type="submit" class="btn">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="small">No feedback found.</p>
                    <?php endif; ?>

                <?php else: ?>
                    <p>Invalid view selected</p>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <script>
    // Ensure sidebar menu links perform a full navigation
    document.addEventListener('DOMContentLoaded', function() {
        var menuLinks = document.querySelectorAll('.menu a');
        menuLinks.forEach(function(a){
            a.addEventListener('click', function(e){
                var href = a.getAttribute('href');
                if (!href || href === '#') return; // placeholder

                // Force navigation to href (reload) so server-side view renders
                var target = new URL(href, window.location.href).href;
                if (window.location.href !== target) {
                    window.location.href = target;
                } else {
                    window.location.reload();
                }
                e.preventDefault();
            });
        });
    });
    </script>

</body>
</html>
