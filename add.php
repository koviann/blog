<?php
require "db.php";

if (!can_add()) {
    include "header.php";
    echo '<div class="card">Добавлять новости могут только авторы и администратор. <a href="login.php">Войти</a></div>';
    include "footer.php";
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $text = trim($_POST['text'] ?? '');
    $tags = trim($_POST['tags'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $cat = (int)($_POST['category'] ?? 0);

    if ($title == "" || $text == "") {
        $error = "Заполните заголовок и текст новости.";
    } else {
        if ($author == "") { $author = $_SESSION['name']; }
        $ti = mysqli_real_escape_string($conn, $title);
        $au = mysqli_real_escape_string($conn, $author);
        $tx = mysqli_real_escape_string($conn, $text);
        $im = mysqli_real_escape_string($conn, $image);
        $d = date("Y-m-d");
        $catSql = $cat > 0 ? $cat : "NULL";
        mysqli_query($conn, "INSERT INTO articles (title, text, author, date, image, category_id) VALUES ('$ti', '$tx', '$au', '$d', '$im', $catSql)");
        $new_id = mysqli_insert_id($conn);

        $parts = explode(",", $tags);
        foreach ($parts as $p) {
            $p = mb_strtolower(trim($p));
            if ($p == "") { continue; }
            $pe = mysqli_real_escape_string($conn, $p);
            $r = mysqli_query($conn, "SELECT id FROM tags WHERE name = '$pe'");
            if ($row = mysqli_fetch_assoc($r)) {
                $tag_id = (int)$row['id'];
            } else {
                mysqli_query($conn, "INSERT INTO tags (name) VALUES ('$pe')");
                $tag_id = mysqli_insert_id($conn);
            }
            mysqli_query($conn, "INSERT IGNORE INTO article_tag (article_id, tag_id) VALUES ($new_id, $tag_id)");
        }

        header("Location: news.php?id=$new_id");
        exit;
    }
}

$cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
include "header.php";
?>

<p><a href="index.php">Назад к списку новостей</a></p>

<div class="card">
    <h2>Добавить новость</h2>
    <?php if ($error != "") { ?><p class="error"><?= $error ?></p><?php } ?>
    <form method="post" action="add.php">
        Заголовок:<br>
        <input type="text" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"><br>
        Автор:<br>
        <input type="text" name="author" placeholder="<?= htmlspecialchars($_SESSION['name']) ?>" value="<?= htmlspecialchars($_POST['author'] ?? '') ?>"><br>
        Текст новости:<br>
        <textarea name="text" rows="8"><?= htmlspecialchars($_POST['text'] ?? '') ?></textarea><br>
        Теги (через запятую):<br>
        <input type="text" name="tags" placeholder="например: город, спорт" value="<?= htmlspecialchars($_POST['tags'] ?? '') ?>"><br>
        Ссылка на картинку (необязательно):<br>
        <input type="text" name="image" placeholder="https://..." value="<?= htmlspecialchars($_POST['image'] ?? '') ?>"><br>
        Категория:<br>
        <select name="category">
            <option value="0">Без категории</option>
            <?php while ($c = mysqli_fetch_assoc($cats)) { ?>
                <option value="<?= (int)$c['id'] ?>" <?= ((int)($_POST['category'] ?? 0) == (int)$c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php } ?>
        </select><br>
        <button type="submit">Опубликовать</button>
    </form>
</div>

<?php include "footer.php"; ?>