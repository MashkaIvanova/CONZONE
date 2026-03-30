<?php
session_start();
require_once 'config/database.php';

$is_logged_in = isset($_SESSION['user_id']);
$username = $_SESSION['username'] ?? '';
$avatar = $_SESSION['avatar'] ?? 'userwomen.png';

// Получаем только НОВОСТИ (альбомы и события) — последние 4
$stmt = $pdo->query("
    SELECT 
        'album' as type,
        a.id,
        a.title,
        a.title_clean,
        a.slug,
        a.release_date as date,
        a.cover_wide,
        ar.name as artist_name
    FROM albums a
    JOIN artists ar ON a.artist_id = ar.id
    WHERE a.slug IN ('bully', 'dont-tap-ta-glass', 'dont-be-dumb')
    
    UNION ALL
    
    SELECT 
        'event' as type,
        e.id,
        e.title,
        NULL as title_clean,
        e.slug,
        e.event_date as date,
        e.cover_wide,
        ar.name as artist_name
    FROM events e
    LEFT JOIN artists ar ON e.artist_id = ar.id
    WHERE e.slug = 'lil-wayne-birthday'
    
    ORDER BY date DESC
");
$items = $stmt->fetchAll();
$first = array_shift($items);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CONZONE | Perfect Center Edition</title>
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

    <!-- БОЛЬШАЯ НОВОСТЬ -->
    <a href="<?= $first['type'] == 'album' ? 'album.php' : 'event.php' ?>?slug=<?= $first['slug'] ?>" class="news-card main-news">
        <div class="label">NEWS</div>
        <div class="card-content">
            <div class="text-block">
    <h1>
        <?= htmlspecialchars($first['title_clean'] ?? $first['title']) ?>
        <?= htmlspecialchars($first['title']) ?>
    </h1>
    <p class="meta">By <?= htmlspecialchars($first['artist_name']) ?> / <?= date('M. d Y', strtotime($first['date'])) ?></p>
</div>
            <div class="img-block-main">
                <img src="images/<?= $first['cover_wide'] ?>" alt="<?= $first['title'] ?>">
            </div>
        </div>
    </a>

    <!-- СЕТКА НОВОСТЕЙ -->
    <section class="news-grid">
        <?php foreach ($items as $item): ?>
        <a href="<?= $item['type'] == 'album' ? 'album.php' : 'event.php' ?>?slug=<?= $item['slug'] ?>" class="news-card">
            <div class="label">NEWS</div>
            <h3><?= htmlspecialchars($item['title_clean'] ?? $item['title']) ?></h3>
            <img src="images/<?= $item['cover_wide'] ?>" class="grid-img">
        </a>
        <?php endforeach; ?>
    </section>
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
    
    // Отправка формы при нажатии Enter (с проверкой)
    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && input.value.trim().length > 0) {
            window.location.href = 'search.php?q=' + encodeURIComponent(input.value.trim());
        }
    });
</script>
</body>
</html>