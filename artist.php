<?php
session_start();
require_once 'config/database.php';

$is_logged_in = isset($_SESSION['user_id']);
$username = $_SESSION['username'] ?? '';
$avatar = $_SESSION['avatar'] ?? 'userwomen.png';

$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header('Location: artists.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM artists WHERE slug = ?");
$stmt->execute([$slug]);
$artist = $stmt->fetch();

if (!$artist) {
    header('Location: artists.php');
    exit;
}

// Получаем биографию
$bioStmt = $pdo->prepare("SELECT * FROM biographies WHERE artist_id = ?");
$bioStmt->execute([$artist['id']]);
$bio = $bioStmt->fetch();

// Получаем жанры артиста
$genreStmt = $pdo->prepare("
    SELECT g.* FROM genres g
    JOIN genre_artists ga ON g.id = ga.genre_id
    WHERE ga.artist_id = ?
");
$genreStmt->execute([$artist['id']]);
$genres = $genreStmt->fetchAll();

// Получаем альбомы артиста
$albumStmt = $pdo->prepare("SELECT * FROM albums WHERE artist_id = ? AND type = 'album' ORDER BY release_date DESC");
$albumStmt->execute([$artist['id']]);
$albums = $albumStmt->fetchAll();

// Получаем синглы (треки без альбома или выделенные)
$singleStmt = $pdo->prepare("
    SELECT t.*, a.title as album_title, a.slug as album_slug
    FROM tracks t
    JOIN albums a ON t.album_id = a.id
    WHERE a.artist_id = ? AND a.type = 'single'
    ORDER BY t.created_at DESC
");
$singleStmt->execute([$artist['id']]);
$singles = $singleStmt->fetchAll();

// Получаем популярные треки
$trackStmt = $pdo->prepare("
    SELECT t.*, a.title as album_title, a.slug as album_slug
    FROM tracks t
    JOIN albums a ON t.album_id = a.id
    WHERE a.artist_id = ?
    ORDER BY t.created_at DESC
    LIMIT 10
");
$trackStmt->execute([$artist['id']]);
$tracks = $trackStmt->fetchAll();

// Получаем соцсети
$socialStmt = $pdo->prepare("SELECT * FROM artist_socials WHERE artist_id = ?");
$socialStmt->execute([$artist['id']]);
$socials = $socialStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CONZONE | <?= htmlspecialchars($artist['name']) ?></title>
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
            <a href="artists.php" class="nav-btn active">ARTISTS</a>
            <div class="nav-divider"></div>
            <a href="genres.php" class="nav-btn">GENRES</a>
        </div>
    </nav>

    <div class="artist-vertical">
        <!-- ИНФОРМАЦИЯ ОБ АРТИСТЕ -->
        <div class="artist-card-wide">
            <div class="artist-card-content">
                <div class="artist-text-block">
                    <div class="label">ARTIST</div>
                    <h3><?= htmlspecialchars($artist['name']) ?></h3>
                    
                   <!-- ЖАНРЫ (кликабельные) -->
<?php if (count($genres) > 0): ?>
<div class="artist-genres">
    <?php foreach ($genres as $genre): ?>
    <a href="genre.php?slug=<?= $genre['slug'] ?>" class="genre-tag"><?= htmlspecialchars($genre['name']) ?></a>
    <?php endforeach; ?>
</div>
<?php endif; ?>
                    
                    <!-- КРАТКАЯ БИОГРАФИЯ -->
                    <p class="artist-description"><?= nl2br(htmlspecialchars($artist['bio'])) ?></p>
                    
                    <!-- СОЦСЕТИ -->
                    <?php if (count($socials) > 0): ?>
                    <div class="artist-info" style="margin-top: 20px;">
                        <div class="social-links">
                            <?php foreach ($socials as $social): ?>
                            <a href="<?= $social['url'] ?>" class="social-link" target="_blank">
                                <img src="images/<?= $social['icon'] ?>" class="social-icon">
                                <?= strtoupper($social['platform']) ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="artist-img-block">
                    <img src="images/<?= $artist['image'] ?>" class="artist-img-wide">
                </div>
            </div>
        </div>

        <!-- ДИСКОГРАФИЯ: АЛЬБОМЫ -->
        <?php if (count($albums) > 0): ?>
        <div class="highlights-column" style="margin-top: 20px;">
            <div class="section-label-sm">ALBUMS</div>
            <div class="section-subtitle">Studio albums by <?= htmlspecialchars($artist['name']) ?></div>
            <?php foreach ($albums as $album): ?>
            <a href="album.php?slug=<?= $album['slug'] ?>" class="highlight">
                <div class="highlight-label"><?= htmlspecialchars($album['title']) ?> <span class="album-year">(<?= date('Y', strtotime($album['release_date'])) ?>)</span></div>
                <div class="highlight-text"><?= htmlspecialchars($album['description']) ?></div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- ДИСКОГРАФИЯ: СИНГЛЫ -->
        <?php if (count($singles) > 0): ?>
        <div class="highlights-column" style="margin-top: 20px;">
            <div class="section-label-sm">SINGLES</div>
            <div class="section-subtitle">Standalone singles and EPs</div>
            <?php foreach ($singles as $single): ?>
            <a href="track.php?slug=<?= $single['slug'] ?>" class="highlight">
                <div class="highlight-label"><?= htmlspecialchars($single['title']) ?></div>
                <div class="highlight-text">Released: <?= date('F d, Y', strtotime($single['created_at'])) ?></div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- ПОПУЛЯРНЫЕ ТРЕКИ -->
        <?php if (count($tracks) > 0): ?>
        <div class="highlights-column" style="margin-top: 20px;">
            <div class="section-label-sm">POPULAR TRACKS</div>
            <div class="section-subtitle">Most streamed songs</div>
            <?php foreach ($tracks as $track): ?>
            <a href="track.php?slug=<?= $track['slug'] ?>" class="highlight">
                <div class="highlight-label"><?= htmlspecialchars($track['title']) ?></div>
                <div class="highlight-text">From: <?= htmlspecialchars($track['album_title']) ?></div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- РАСШИРЕННАЯ БИОГРАФИЯ -->
        <?php if ($bio): ?>
        <div class="bio-full">
            <div class="bio-section">
                <div class="bio-section-title">FULL BIOGRAPHY</div>
                <div class="bio-section-text"><?= nl2br(htmlspecialchars($bio['full_bio'])) ?></div>
            </div>
            
            <?php if ($bio['early_life']): ?>
            <div class="bio-section">
                <div class="bio-section-title">EARLY LIFE</div>
                <div class="bio-section-text"><?= nl2br(htmlspecialchars($bio['early_life'])) ?></div>
            </div>
            <?php endif; ?>
            
            <?php if ($bio['career']): ?>
            <div class="bio-section">
                <div class="bio-section-title">CAREER</div>
                <div class="bio-section-text"><?= nl2br(htmlspecialchars($bio['career'])) ?></div>
            </div>
            <?php endif; ?>
            
            <?php if ($bio['legacy']): ?>
            <div class="bio-section">
                <div class="bio-section-title">LEGACY</div>
                <div class="bio-section-text"><?= nl2br(htmlspecialchars($bio['legacy'])) ?></div>
            </div>
            <?php endif; ?>
            
            <?php if ($bio['fun_facts']): ?>
            <div class="bio-section">
                <div class="bio-section-title">FUN FACTS</div>
                <div class="bio-section-text"><?= nl2br(htmlspecialchars($bio['fun_facts'])) ?></div>
            </div>
            <?php endif; ?>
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