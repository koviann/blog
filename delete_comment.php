<?php
require "db.php";
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article = isset($_GET['article']) ? (int)$_GET['article'] : 0;

$r = mysqli_query($conn, "SELECT user_id FROM comments WHERE id = $id");
$c = mysqli_fetch_assoc($r);
$mozhno = is_admin() || (logged() && $c && $c['user_id'] !== null && (int)$c['user_id'] == (int)$_SESSION['user_id']);
if ($mozhno) {
    mysqli_query($conn, "DELETE FROM comments WHERE id = $id");
}
header("Location: news.php?id=$article");
exit;