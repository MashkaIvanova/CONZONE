<?php
session_start();
require_once 'config/database.php';

$is_logged_in = isset($_SESSION['user_id']);
$username = $_SESSION['username'] ?? '';
$avatar = $_SESSION['avatar'] ?? 'userwomen.png';

$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header('Location: genres.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM genres WHERE slug = ?");
$stmt->execute([$slug]);
$genre = $stmt->fetch();

if (!$genre) {
    header('Location: genres.php');
    exit;
}

// Получаем популярных артистов жанра
$artistStmt = $pdo->prepare("
    SELECT a.* FROM artists a
    JOIN genre_artists ga ON a.id = ga.artist_id
    WHERE ga.genre_id = ?
");
$artistStmt->execute([$genre['id']]);
$artists = $artistStmt->fetchAll();

// Получаем популярные треки жанра
$trackStmt = $pdo->prepare("
    SELECT t.*, ar.name as artist_name, alb.title as album_title
    FROM tracks t
    JOIN genre_tracks gt ON t.id = gt.track_id
    JOIN albums alb ON t.album_id = alb.id
    JOIN artists ar ON alb.artist_id = ar.id
    WHERE gt.genre_id = ?
    ORDER BY t.created_at DESC
    LIMIT 10
");
$trackStmt->execute([$genre['id']]);
$tracks = $trackStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CONZONE | <?= htmlspecialchars($genre['name']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="header-inner">
        <div class="logo-wrapper">
            <a href="index.php"><img src="images/conzone.jpg" alt="CONZONE" class="logo"></a>
        </div>
        <div class="search-wrapper">
            <div class="search-container">
                <img src="images/search.png" class="search-icon-img">
                <input type="text" id="main-search" placeholder="Search lyrics and more...">
                <div class="search-results-dropdown" id="search-dropdown">
                    <div class="result-block"><div class="result-header"><span class="res-label">ARTIST</span><div class="res-line"></div></div><div class="res-value">JPEGMAFIA</div></div>
                    <div class="result-block"><div class="result-header"><span class="res-label">LYRICS</span><div class="res-line"></div></div><div class="res-value">‘Kingdom Hearts Key’</div></div>
                    <div class="result-block"><div class="result-header"><span class="res-label">GENRES</span><div class="res-line"></div></div><div class="res-value">Alternative hip-hop</div></div>
                </div>
            </div>
        </div>
        <div class="auth-group">
            <?php if ($is_logged_in): ?>
            <a href="account.php" class="user-info">
                <img src="images/<?= $avatar ?>" class="user-avatar" alt="avatar">
                <span class="username"><?= htmlspecialchars($username) ?></span>
            </a>
            <?php else: ?>
            <a href="signup.php" class="btn">SIGN UP</a>
            <a href="signin.php" class="btn">SIGN IN</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="container">
    <nav class="nav-bar">
        <div class="nav-content">
            <a href="lyrics.php" class="nav-btn">LYRICS</a>
            <div class="nav-divider"></div>
            <a href="artists.php" class="nav-btn">ARTISTS</a>
            <div class="nav-divider"></div>
            <a href="genres.php" class="nav-btn active">GENRES</a>
        </div>
    </nav>

    <div class="news-wide">
        <div class="news-wide-header">
            <div class="label">GENRE</div>
            <h1><?= htmlspecialchars($genre['name']) ?></h1>
        </div>

        <!-- ГАЛЕРЕЯ: КАРТИНКА ЖАНРА -->
        <div class="gallery-row">
            <div class="gallery-item">
                <img src="images/<?= $genre['image'] ?? 'placeholder.jpg' ?>" alt="<?= $genre['name'] ?>">
            </div>
        </div>

        <!-- ОПИСАНИЕ ЖАНРА -->
        <div class="text-columns">
            <p><?= nl2br(htmlspecialchars($genre['description'])) ?></p>
        </div>

        <!-- ПОПУЛЯРНЫЕ АРТИСТЫ -->
        <?php if (count($artists) > 0): ?>
        <div class="highlights-column">
            <div class="section-label-sm">KEY ARTISTS</div>
            <div class="section-subtitle">Artists who defined the sound</div>
            <?php foreach ($artists as $artist): ?>
            <a href="artist.php?slug=<?= $artist['slug'] ?>" class="highlight">
                <div class="highlight-label"><?= htmlspecialchars($artist['name']) ?></div>
                <div class="highlight-text"><?= htmlspecialchars($artist['bio']) ?></div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- ПОПУЛЯРНЫЕ ТРЕКИ -->
        <?php if (count($tracks) > 0): ?>
        <div class="highlights-column">
            <div class="section-label-sm">ESSENTIAL TRACKS</div>
            <div class="section-subtitle">The songs that define the genre</div>
            <?php foreach ($tracks as $track): ?>
            <a href="track.php?slug=<?= $track['slug'] ?>" class="highlight">
                <div class="highlight-label"><?= htmlspecialchars($track['title']) ?></div>
                <div class="highlight-text"><?= htmlspecialchars($track['artist_name']) ?> — <?= htmlspecialchars($track['album_title']) ?></div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</main>

<script>
    const input = document.getElementById('main-search');
    const dropdown = document.getElementById('search-dropdown');
    input.addEventListener('input', () => {
        if (input.value.length > 0) dropdown.classList.add('show');
        else dropdown.classList.remove('show');
    });
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.search-container')) dropdown.classList.remove('show');
    });
    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && input.value.trim().length > 0) {
            window.location.href = 'search.php?q=' + encodeURIComponent(input.value.trim());
        }
    });
</script>
</body>
</html>