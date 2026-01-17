<?php session_start(); require 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>GamingHub 2026</title>
</head>
<body>
    <nav>
        <h2>GamingHub</h2>
        <div>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="upload.php">Upload</a> | <a href="logout.php">Logout</a>
                <?php if($_SESSION['is_admin']) echo '| <a href="admin/dashboard.php">Admin</a>'; ?>
            <?php else: ?>
                <a href="login.php">Login</a> | <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
    <div class="video-grid">
        <?php
        $stmt = $pdo->query("SELECT * FROM videos WHERE status = 'approved'");
        while($v = $stmt->fetch()) {
            echo "<div class='card'>
                    <h3>".htmlspecialchars($v['title'])."</h3>
                    <p>".htmlspecialchars($v['description'])."</p>
                    <a href='view.php?id=".$v['id']."'>Watch & Rate</a>
                  </div>";
        }
        ?>
    </div>
</body>
</html>