<?php
require "db.php";

if (logged()) { header("Location: index.php"); exit; }

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if ($name == "" || $email == "" || $pass == "") {
        $error = "Заполните все поля.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Некорректный email.";
    } elseif (strlen($pass) < 4) {
        $error = "Пароль должен быть не короче 4 символов.";
    } elseif ($pass != $pass2) {
        $error = "Пароли не совпадают.";
    } else {
        $e = mysqli_real_escape_string($conn, $email);
        $r = mysqli_query($conn, "SELECT id FROM users WHERE email = '$e'");
        if (mysqli_num_rows($r) > 0) {
            $error = "Пользователь с таким email уже зарегистрирован.";
        } else {
            $n = mysqli_real_escape_string($conn, $name);
            $h = password_hash($pass, PASSWORD_DEFAULT);
            mysqli_query($conn, "INSERT INTO users (name, email, password, role) VALUES ('$n', '$e', '$h', 'reader')");
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['name'] = $name;
            $_SESSION['role'] = 'reader';
            header("Location: index.php");
            exit;
        }
    }
}

include "header.php";
?>

<div class="card">
    <h2>Регистрация</h2>
    <?php if ($error != "") { ?><p class="error"><?= $error ?></p><?php } ?>
    <form method="post" action="register.php">
        Имя:<br>
        <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"><br>
        Email:<br>
        <input type="text" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"><br>
        Пароль:<br>
        <input type="password" name="password"><br>
        Повторите пароль:<br>
        <input type="password" name="password2"><br>
        <button type="submit">Зарегистрироваться</button>
    </form>
    <p class="meta">После регистрации вы сможете оставлять комментарии. Уже есть аккаунт? <a href="login.php">Войти</a></p>
</div>

<?php include "footer.php"; ?>