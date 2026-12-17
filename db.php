<?php
session_start();

// подключение к MySQL (XAMPP: root без пароля)
$conn = mysqli_connect("localhost", "root", "");
if (!$conn) {
    die("Не удалось подключиться к MySQL: " . mysqli_connect_error());
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS novostnik CHARACTER SET utf8mb4");
mysqli_select_db($conn, "novostnik");
mysqli_set_charset($conn, "utf8mb4");

// таблицы
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('reader','author','admin') DEFAULT 'reader'
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    text TEXT NOT NULL,
    author VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    image VARCHAR(500) DEFAULT '',
    category_id INT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    user_id INT NULL,
    name VARCHAR(100) NOT NULL,
    text TEXT NOT NULL,
    date DATETIME NOT NULL,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS article_tag (
    article_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (article_id, tag_id),
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
)");

// если база осталась от старой версии — добавляем колонку user_id
$chk = mysqli_query($conn, "SHOW COLUMNS FROM comments LIKE 'user_id'");
if (mysqli_num_rows($chk) == 0) {
    mysqli_query($conn, "ALTER TABLE comments ADD COLUMN user_id INT NULL");
}

// стартовые пользователи, если их нет
$ru = mysqli_query($conn, "SELECT COUNT(*) AS c FROM users");
if (mysqli_fetch_assoc($ru)['c'] == 0) {
    $p1 = password_hash('admin123', PASSWORD_DEFAULT);
    $p2 = password_hash('author123', PASSWORD_DEFAULT);
    $p3 = password_hash('reader123', PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (id, name, email, password, role) VALUES
        (1, 'Администратор', 'admin@blog.ru', '$p1', 'admin'),
        (2, 'Аня', 'anya@blog.ru', '$p2', 'author'),
        (3, 'Катя', 'katya@blog.ru', '$p3', 'reader')");
}

// стартовые новости, если их нет
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM articles");
if (mysqli_fetch_assoc($r)['c'] == 0) {
    mysqli_query($conn, "INSERT IGNORE INTO categories (id, name) VALUES
        (1,'Город'),(2,'Наука'),(3,'Спорт'),(4,'Кино'),(5,'Технологии'),(6,'Еда')");

    mysqli_query($conn, "INSERT IGNORE INTO tags (id, name) VALUES
        (1,'город'),(2,'природа'),(3,'наука'),(4,'космос'),(5,'спорт'),(6,'кино'),(7,'технологии'),(8,'еда')");

    mysqli_query($conn, "INSERT INTO articles (id, title, text, author, date, image, category_id) VALUES
        (1, 'В городе открылся новый парк', 'В центре города наконец-то открылся новый парк «Южный». Там сделали велодорожки, большую детскую площадку и озеро с утками.\n\nНа открытие пришло почти пятьсот человек. Вход свободный, а по выходным будут работать бесплатные мастер-классы.', 'Аня', '2026-12-05', 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=800&q=60', 1),
        (2, 'Учёные нашли новую планету', 'Астрономы обнаружили планету, которая очень похожа на Землю. Она находится в 120 световых годах от нас и вращается вокруг своей звезды.\n\nУчёные говорят, что там может быть вода. Пока точно неизвестно, есть ли там жизнь, но телескопы уже направили на планету и продолжают наблюдения.', 'Максим', '2026-12-08', 'https://images.unsplash.com/photo-1462331940025-496dfbfc7564?auto=format&fit=crop&w=800&q=60', 2),
        (3, 'Наша команда выиграла чемпионат', 'В финале городского чемпионата наша команда победила со счётом 3:1. Решающий гол забили на последней минуте матча.\n\nБолельщики поддерживали команду весь сезон. Тренер сказал, что это лучшая игра за последние пять лет. Поздравляем ребят!', 'Редакция', '2026-12-12', 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=800&q=60', 3),
        (4, 'Топ-5 фильмов этой зимы', 'Зима — лучшее время, чтобы ходить в кино. Мы собрали пять фильмов, которые точно стоит посмотреть: от новогодней комедии до фантастики про космос.\n\nА какой фильм понравился вам? Пишите в комментариях!', 'Аня', '2026-12-14', 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=800&q=60', 4),
        (5, 'Вышел новый смартфон с гибким экраном', 'Компания показала смартфон, который складывается пополам как книжка. Экран при этом не ломается и не мнётся.\n\nПродажи начнутся в январе. Цена пока высокая, но журналисты, которые уже подержали его в руках, говорят, что это будущее телефонов.', 'Максим', '2026-12-16', 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=800&q=60', 5),
        (6, 'Рецепт идеальных блинов', 'Делимся проверенным рецептом тонких блинов: молоко, два яйца, мука, щепотка соли и ложка сахара. Секрет — дать тесту постоять 20 минут.\n\nЖарить лучше на хорошо разогретой сковороде. Подавайте со сметаной, мёдом или вареньем. Приятного аппетита!', 'Редакция', '2026-12-17', 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?auto=format&fit=crop&w=800&q=60', 6)");

    mysqli_query($conn, "INSERT IGNORE INTO article_tag (article_id, tag_id) VALUES
        (1,1),(1,2),(2,3),(2,4),(3,5),(4,6),(5,7),(6,8)");

    mysqli_query($conn, "INSERT INTO comments (article_id, user_id, name, text, date) VALUES
        (1, 3, 'Катя', 'Ура, наконец-то! Давно ждали.', '2026-12-06 10:15:00'),
        (3, NULL, 'Олег', 'Молодцы! Смотрел весь матч.', '2026-12-12 21:40:00'),
        (3, NULL, 'Марина', 'Гордость города!', '2026-12-13 09:05:00'),
        (4, NULL, 'Дима', 'Посоветуйте что-нибудь доброе.', '2026-12-15 18:22:00')");
}

// помощники для проверки прав
function logged() { return isset($_SESSION['user_id']); }
function is_admin() { return logged() && $_SESSION['role'] == 'admin'; }
function can_add() { return logged() && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'author'); }
function role_name($r) {
    $m = array('reader' => 'читатель', 'author' => 'автор', 'admin' => 'администратор');
    return isset($m[$r]) ? $m[$r] : $r;
}