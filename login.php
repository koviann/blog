<?php
require "db.php";

if (logged()) { header("Location: index.php"); exit; }

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $e = mysqli_real_escape_string($conn, $email);
    $r = mysqli_query($conn, "SELECT * FROM users WHERE email = '$e'");
    $u = mysqli_fetch_assoc($r);
    if ($u && password_verify($pass, $u['password'])) {
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['name'] = $u['name'];
        $_SESSION['role'] = $u['role'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Неверный email или пароль.";
    }
}

include "header.php";
?>

<div class="card">
    <h2>Вход</h2>
    <?php if ($error != "") { ?><p class="error"><?= $error ?></p><?php } ?>
    <form method="post" action="login.php">
        Email:<br>
        <input type="text" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"><br>
        Пароль:<br>
        <input type="password" name="password"><br>
        <button type="submit">Войти</button>
    </form>
    <p class="meta">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
</div>

<?php include "footer.php"; ?>