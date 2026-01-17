<?php
session_start(); require 'db.php';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $v_id = $_POST['video_id'];
    $u_id = $_SESSION['user_id'];
    $scores = [(int)$_POST['e'], (int)$_POST['c'], (int)$_POST['cr'], (int)$_POST['s'], (int)$_POST['q']];
    
    $overall = number_format(array_sum($scores) / 5, 1);
    $review = strip_tags($_POST['review']);

    $sql = "INSERT INTO ratings (video_id, user_id, editing, content, creativity, soundtrack, quality, overall_score, review_text) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE editing=?, content=?, creativity=?, soundtrack=?, quality=?, overall_score=?, review_text=?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$v_id, $u_id, ...$scores, $overall, $review, ...$scores, $overall, $review]);
    header("Location: view.php?id=$v_id");
}