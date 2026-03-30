<?php
session_start();
require_once 'config/database.php';

$is_logged_in = isset($_SESSION['user_id']);
$username = $_SESSION['username'] ?? '';
$avatar = $_SESSION['avatar'] ?? 'userwomen.png';

$slug = $_GET['slug'] ?? '';

// Получаем событие из таблицы events
$stmt = $pdo->prepare("
    SELECT e.*, ar.name as artist_name, ar.slug as artist_slug, ar.image as artist_image
    FROM events e
    LEFT JOIN artists ar ON e.artist_id = ar.id
    WHERE e.slug = ?
");
$stmt->execute([$slug]);
$event = $stmt->fetch();

if (!$event) {
    header('Location: index.php');
    exit;
}

// Определяем тип события
$event_type = $event['type'] ?? 'news';

// Получаем альбомы для отображения
$artistAlbums = [];
$section_title = '';
$section_subtitle = '';

if ($event['artist_id']) {
    $albumStmt = $pdo->prepare("SELECT * FROM albums WHERE artist_id = ? ORDER BY release_date DESC");
    $albumStmt->execute([$event['artist_id']]);
    $artistAlbums = $albumStmt->fetchAll();
    
    $section_title = 'ESSENTIAL ALBUMS';
    $section_subtitle = 'The most important releases from ' . htmlspecialchars($event['artist_name']);
} elseif ($event_type == 'genre') {
    $albumStmt = $pdo->prepare("SELECT * FROM albums ORDER BY release_date DESC LIMIT 5");
    $albumStmt->execute();
    $artistAlbums = $albumStmt->fetchAll();
    
    $section_title = 'ESSENTIAL ' . strtoupper($event['title']);
    $section_subtitle = 'Defining albums of the genre';
} else {
    $albumStmt = $pdo->prepare("SELECT * FROM albums ORDER BY release_date DESC LIMIT 5");
    $albumStmt->execute();
    $artistAlbums = $albumStmt->fetchAll();
    
    $section_title = 'POPULAR ALBUMS';
    $section_subtitle = 'Check out these great releases';
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CONZONE | <?= htmlspecialchars($event['title']) ?></title>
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
            <a href="genres.php" class="nav-btn">GENRES</a>
        </div>
    </nav>

    <div class="news-wide">
        <div class="news-wide-header">
            <div class="label"><?= strtoupper($event_type) ?></div>
            <h1><?= htmlspecialchars($event['title']) ?></h1>
            <div class="meta">
                <?= $event['artist_name'] ? 'BY ' . htmlspecialchars($event['artist_name']) . ' / ' : '' ?>
                <?= date('F d, Y', strtotime($event['event_date'])) ?>
            </div>
        </div>

<!-- ГАЛЕРЕЯ: 3 КАРТИНКИ (ДЛЯ ИВЕНТОВ) -->
<div class="gallery-row">
    <div class="gallery-item"><img src="images/<?= $event['cover_square'] ?>"></div>
    <div class="gallery-item"><img src="images/<?= $event['cover_third'] ?>"></div>
    <?php if ($event['artist_slug']): ?>
    <a href="artist.php?slug=<?= $event['artist_slug'] ?>" class="gallery-item">
        <img src="images/<?= $event['cover_wide'] ?>">
    </a>
    <?php else: ?>
    <div class="gallery-item"><img src="images/<?= $event['cover_wide'] ?>"></div>
    <?php endif; ?>
</div>

        <div class="text-columns">
            <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>
        </div>

        <!-- АЛЬБОМЫ / ДИСКОГРАФИЯ -->
        <?php if (count($artistAlbums) > 0): ?>
        <div class="highlights-column">
            <div class="section-label-sm"><?= $section_title ?></div>
            <div class="section-subtitle"><?= $section_subtitle ?></div>
            <?php foreach ($artistAlbums as $album): ?>
            <a href="album.php?slug=<?= $album['slug'] ?>" class="highlight">
                <div class="highlight-label"><?= htmlspecialchars($album['title']) ?></div>
                <div class="highlight-text">Released: <?= date('F d, Y', strtotime($album['release_date'])) ?></div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="credits-light">
            <span>Celebrating <?= htmlspecialchars($event['artist_name'] ?? $event['title']) ?></span>
        </div>
    </div>
</main>

<script>
    const input = document.getElementById('main-search');
    const dropdown = document.getElementById('search-dropdown');
    
    input.addEventListener('input', () => {
        if (input.value.length > 0) {
            dropdown.classList.add('show');
        } else {
            dropdown.classList.remove('show');
        }
    });
    
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.search-container')) {
            dropdown.classList.remove('show');
        }
    });
    
    // Отправка формы при нажатии Enter
    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && input.value.trim().length > 0) {
            window.location.href = 'search.php?q=' + encodeURIComponent(input.value.trim());
        }
    });
</script>
</body>
</html>