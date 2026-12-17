<?php
require "db.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : "";
$tag = isset($_GET['tag']) ? trim($_GET['tag']) : "";

$sql = "SELECT a.*, c.name AS cat FROM articles a LEFT JOIN categories c ON c.id = a.category_id";
if ($tag != "") {
    $t = mysqli_real_escape_string($conn, $tag);
    $sql .= " JOIN article_tag at ON at.article_id = a.id JOIN tags t ON t.id = at.tag_id AND t.name = '$t'";
}
if ($q != "") {
    $s = mysqli_real_escape_string($conn, $q);
    $sql .= " WHERE (a.title LIKE '%$s%' OR a.text LIKE '%$s%')";
}
$sql .= " ORDER BY a.date DESC, a.id DESC";
$res = mysqli_query($conn, $sql);
$count = mysqli_num_rows($res);

$tags_res = mysqli_query($conn, "SELECT t.name, COUNT(at.article_id) AS cnt
    FROM tags t LEFT JOIN article_tag at ON at.tag_id = t.id
    GROUP BY t.id, t.name HAVING cnt > 0 ORDER BY t.name");

include "header.php";
?>

<div class="card">
    <form method="get" action="index.php" class="search">
        <b>Поиск:</b>
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Введите слово...">
        <button type="submit">Найти</button>
        <?php if ($q != "" || $tag != "") { ?><a href="index.php">Сбросить</a><?php } ?>
    </form>
    <p><b>Теги:</b>
        <a class="tag <?= $tag == "" ? "active" : "" ?>" href="index.php?q=<?= urlencode($q) ?>">все</a>
        <?php while ($t = mysqli_fetch_assoc($tags_res)) { ?>
            <a class="tag <?= $tag == $t['name'] ? "active" : "" ?>" href="index.php?q=<?= urlencode($q) ?>&tag=<?= urlencode($t['name']) ?>"><?= htmlspecialchars($t['name']) ?></a>
        <?php } ?>
    </p>
</div>

<p class="meta">Найдено новостей: <?= $count ?></p>

<?php if ($count == 0) { ?>
    <div class="card">Ничего не найдено. Попробуйте другой запрос.</div>
<?php } ?>

<?php while ($row = mysqli_fetch_assoc($res)) {
    $aid = (int)$row['id'];
    $tr = mysqli_query($conn, "SELECT t.name FROM tags t JOIN article_tag at ON at.tag_id = t.id WHERE at.article_id = $aid");
    $cr = mysqli_query($conn, "SELECT COUNT(*) AS c FROM comments WHERE article_id = $aid");
    $cc = mysqli_fetch_assoc($cr)['c'];
    $short = mb_substr($row['text'], 0, 150);
    if (mb_strlen($row['text']) > 150) { $short .= "..."; }
?>
<div class="card">
    <?php if ($row['image'] != "") { ?>
        <img src="<?= htmlspecialchars($row['image']) ?>" alt="" onerror="this.onerror=null;this.src='https://picsum.photos/seed/news<?= $aid ?>/800/400';">
    <?php } ?>
    <h2><a href="news.php?id=<?= $aid ?>"><?= htmlspecialchars($row['title']) ?></a></h2>
    <p class="meta">
        <?= date("d.m.Y", strtotime($row['date'])) ?> | Автор: <?= htmlspecialchars($row['author']) ?>
        <?php if ($row['cat']) { ?> | Категория: <?= htmlspecialchars($row['cat']) ?><?php } ?>
    </p>
    <p><?= nl2br(htmlspecialchars($short)) ?></p>
    <p><?php while ($t = mysqli_fetch_assoc($tr)) { ?><a class="tag" href="index.php?tag=<?= urlencode($t['name']) ?>"><?= htmlspecialchars($t['name']) ?></a> <?php } ?></p>
    <a class="btn" href="news.php?id=<?= $aid ?>">Читать полностью</a>
    <?php if (is_admin()) { ?>
        <a class="btn btn-red" href="delete.php?id=<?= $aid ?>" onclick="return confirm('Удалить новость?');">Удалить</a>
    <?php } ?>
    <span class="meta">Комментариев: <?= $cc ?></span>
</div>
<?php } ?>

<?php include "footer.php"; ?>