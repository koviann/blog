<?php
require "db.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = "";

// добавление комментария (только для зарегистрированных)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!logged()) {
        $error = "Чтобы оставить комментарий, войдите или зарегистрируйтесь.";
    } else {
        $text = trim($_POST['text'] ?? '');
        if ($text == "") {
            $error = "Напишите текст комментария.";
        } else {
            $uid = (int)$_SESSION['user_id'];
            $n = mysqli_real_escape_string($conn, $_SESSION['name']);
            $t = mysqli_real_escape_string($conn, $text);
            $dt = date("Y-m-d H:i:s");
            mysqli_query($conn, "INSERT INTO comments (article_id, user_id, name, text, date) VALUES ($id, $uid, '$n', '$t', '$dt')");
            header("Location: news.php?id=$id");
            exit;
        }
    }
}

$r = mysqli_query($conn, "SELECT a.*, c.name AS cat FROM articles a LEFT JOIN categories c ON c.id = a.category_id WHERE a.id = $id");
$news = mysqli_fetch_assoc($r);

include "header.php";

if (!$news) {
    echo '<div class="card">Новость не найдена. <a href="index.php">Вернуться к списку</a></div>';
    include "footer.php";
    exit;
}

$comments = mysqli_query($conn, "SELECT * FROM comments WHERE article_id = $id ORDER BY date ASC, id ASC");
$ccount = mysqli_num_rows($comments);
$tr = mysqli_query($conn, "SELECT t.name FROM tags t JOIN article_tag at ON at.tag_id = t.id WHERE at.article_id = $id");
?>

<p><a href="index.php">Назад к списку новостей</a></p>

<div class="card">
    <?php if ($news['image'] != "") { ?>
        <img src="<?= htmlspecialchars($news['image']) ?>" alt="" onerror="this.onerror=null;this.src='https://picsum.photos/seed/news<?= $id ?>/800/400';">
    <?php } ?>
    <h2><?= htmlspecialchars($news['title']) ?></h2>
    <p class="meta">
        <?= date("d.m.Y", strtotime($news['date'])) ?> | Автор: <?= htmlspecialchars($news['author']) ?>
        <?php if ($news['cat']) { ?> | Категория: <?= htmlspecialchars($news['cat']) ?><?php } ?>
    </p>
    <p><?= nl2br(htmlspecialchars($news['text'])) ?></p>
    <p><?php while ($t = mysqli_fetch_assoc($tr)) { ?><a class="tag" href="index.php?tag=<?= urlencode($t['name']) ?>"><?= htmlspecialchars($t['name']) ?></a> <?php } ?></p>
</div>

<h3>Комментарии (<?= $ccount ?>)</h3>

<?php if ($ccount == 0) { ?><p class="meta">Комментариев пока нет. Будьте первым.</p><?php } ?>

<?php while ($c = mysqli_fetch_assoc($comments)) {
    $mozhno_udalit = is_admin() || (logged() && $c['user_id'] !== null && (int)$c['user_id'] == (int)$_SESSION['user_id']);
?>
<div class="comment">
    <b><?= htmlspecialchars($c['name']) ?></b>
    <span class="meta"><?= date("d.m.Y H:i", strtotime($c['date'])) ?></span>
    <p><?= nl2br(htmlspecialchars($c['text'])) ?></p>
    <?php if ($mozhno_udalit) { ?>
        <a class="btn btn-red" href="delete_comment.php?id=<?= (int)$c['id'] ?>&article=<?= $id ?>" onclick="return confirm('Удалить комментарий?');">Удалить</a>
    <?php } ?>
</div>
<?php } ?>

<div class="card">
    <h3>Оставить комментарий</h3>
    <?php if (logged()) { ?>
        <?php if ($error != "") { ?><p class="error"><?= $error ?></p><?php } ?>
        <form method="post" action="news.php?id=<?= $id ?>">
            <p class="meta">Вы: <?= htmlspecialchars($_SESSION['name']) ?></p>
            <textarea name="text" rows="4" placeholder="Ваш комментарий"><?= htmlspecialchars($_POST['text'] ?? '') ?></textarea>
            <button type="submit">Отправить</button>
        </form>
    <?php } else { ?>
        <p>Комментарии могут оставлять только зарегистрированные пользователи. <a href="login.php">Войти</a> или <a href="register.php">зарегистрироваться</a>.</p>
    <?php } ?>
</div>

<?php include "footer.php"; ?>