<?php
session_start();
require_once 'config/database.php';

$is_logged_in = isset($_SESSION['user_id']);
$username = $_SESSION['username'] ?? '';
$avatar = $_SESSION['avatar'] ?? 'userwomen.png';

$slug = $_GET['slug'] ?? '';

$stmt = $pdo->prepare("
    SELECT a.*, ar.name as artist_name, ar.slug as artist_slug, ar.image as artist_image
    FROM albums a 
    JOIN artists ar ON a.artist_id = ar.id 
    WHERE a.slug = ?
");
$stmt->execute([$slug]);
$album = $stmt->fetch();

if (!$album) {
    header('Location: index.php');
    exit;
}

$trackStmt = $pdo->prepare("SELECT * FROM tracks WHERE album_id = ? ORDER BY track_number");
$trackStmt->execute([$album['id']]);
$tracks = $trackStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CONZONE | <?= htmlspecialchars($album['title']) ?></title>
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
            <div class="label">EXCLUSIVE</div>
            <h1><?= htmlspecialchars($album['title']) ?></h1>
            <div class="meta">BY <?= htmlspecialchars($album['artist_name']) ?> / <?= date('F d, Y', strtotime($album['release_date'])) ?></div>
        </div>

<div class="gallery-row">
    <div class="gallery-item">
    <img src="images/<?= $album['cover_square'] ?>">
    <div class="gallery-caption">Album Cover</div>
    </div>
    <div class="gallery-item">
        <img src="images/<?= $album['tracklist_image'] ?>">
        <div class="gallery-caption">Tracklist</div>
    </div>
    <a href="artist.php?slug=<?= $album['artist_slug'] ?>" class="gallery-item">
        <img src="images/<?= $album['artist_image'] ?>">
        <div class="gallery-caption">Click to visit artist page →</div>
    </a>
</div>


        <div class="text-columns">
            <p><?= nl2br(htmlspecialchars($album['description'])) ?></p>
        </div>

        <div class="<?= count($tracks) <= 3 ? 'highlights-row' : 'highlights-column' ?>">
            <?php foreach ($tracks as $track): ?>
            <a href="track.php?slug=<?= $track['slug'] ?>" class="highlight">
                <div class="highlight-label"><?= htmlspecialchars($track['title']) ?></div>
                <div class="highlight-text"><?= htmlspecialchars($track['description']) ?></div>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="credits-light">
            <span>Produced by <?= htmlspecialchars($album['artist_name']) ?></span>
            <span>•</span>
            <span>Stream now on all platforms</span>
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