<?php
session_start();

// подключение к базе на InfinityFree
// значения возьми в панели хостинга: MySQL Hostname, Username, Password и имя базы
$conn = mysqli_connect("sql212.infinityfree.com", "if0_43723305", "sosalka2280676", "if0_43723305_novostnik");
if (!$conn) {
    die("Не удалось подключиться к базе: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

// помощники для проверки прав
function logged() { return isset($_SESSION['user_id']); }
function is_admin() { return logged() && $_SESSION['role'] == 'admin'; }
function can_add() { return logged() && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'author'); }
function role_name($r) {
    $m = array('reader' => 'читатель', 'author' => 'автор', 'admin' => 'администратор');
    return isset($m[$r]) ? $m[$r] : $r;
}