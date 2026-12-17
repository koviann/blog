<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Новостник — новостной блог</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="wrap head">
        <div>
            <h1><a href="index.php">Новостник</a></h1>
            <div class="slogan">Новости города, науки, спорта и кино</div>
        </div>
        <div class="nav">
            <?php if (logged()) { ?>
                <span class="who"><?= htmlspecialchars($_SESSION['name']) ?> (<?= role_name($_SESSION['role']) ?>)</span>
                <?php if (can_add()) { ?><a class="btn" href="add.php">Добавить новость</a><?php } ?>
                <a href="logout.php">Выход</a>
            <?php } else { ?>
                <a href="login.php">Вход</a>
                <a class="btn" href="register.php">Регистрация</a>
            <?php } ?>
        </div>
    </div>
</header>
<div class="wrap">