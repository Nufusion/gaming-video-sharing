<?php
session_start(); require '../db.php';
if(!$_SESSION['is_admin']) die("Access Denied");

if(isset($_GET['approve'])) {
    $stmt = $pdo->prepare("UPDATE videos SET status = 'approved' WHERE id = ?");
    $stmt->execute([$_GET['approve']]);
}
?>
<h1>Admin Panel</h1>
<h3>Pending Moderation</h3>
<?php
$pending = $pdo->query("SELECT * FROM videos WHERE status = 'pending'")->fetchAll();
foreach($pending as $v) {
    echo "<div>".$v['title']." <a href='?approve=".$v['id']."'>[Approve]</a></div>";
}
?>


