<?php
require "db.php";
if (!is_admin()) { header("Location: index.php"); exit; }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
mysqli_query($conn, "DELETE FROM articles WHERE id = $id");
header("Location: index.php");
exit;