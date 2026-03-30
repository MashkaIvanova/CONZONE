<?php
session_start();
require_once 'config/database.php';

$is_logged_in = isset($_SESSION['user_id']);
$username = $_SESSION['username'] ?? '';
$avatar = $_SESSION['avatar'] ?? 'userwomen.png';

$slug = $_GET['slug'] ?? '';

$stmt = $pdo->prepare("
    SELECT t.*, a.title as album_title, a.slug as album_slug, a.cover_square,
           ar.name as artist_name, ar.slug as artist_slug, ar.image as artist_image
    FROM tracks t
    JOIN albums a ON t.album_id = a.id
    JOIN artists ar ON a.artist_id = ar.id
    WHERE t.slug = ?
");
$stmt->execute([$slug]);
$track = $stmt->fetch();

if (!$track) {
    header('Location: index.php');
    exit;
}

$socialStmt = $pdo->prepare("SELECT * FROM artist_socials WHERE artist_id = (SELECT artist_id FROM albums WHERE id = ?)");
$socialStmt->execute([$track['album_id']]);
$socials = $socialStmt->fetchAll();

$video_type = $track['video_type'] ?? 'single';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CONZONE | <?= htmlspecialchars($track['title']) ?></title>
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

    <div class="song-page">
        <div class="song-header">
            <a href="album.php?slug=<?= $track['album_slug'] ?>" class="back-link">← BACK TO ALBUM</a>
            <div class="label"><?= htmlspecialchars($track['album_title']) ?> / TRACK <?= $track['track_number'] ?></div>
            <h1><?= htmlspecialchars($track['title']) ?></h1>
            <div class="song-meta"><?= htmlspecialchars($track['artist_name']) ?> | <?= htmlspecialchars($track['description']) ?></div>
        </div>

        <div class="song-two-columns">
            <div class="song-left">
                <div class="song-cover">
                    <img src="images/<?= $track['cover_square'] ?>" alt="<?= $track['album_title'] ?>">
                </div>

                <div class="artist-info">
                    <a href="artist.php?slug=<?= $track['artist_slug'] ?>" class="artist-link">
                        <img src="images/<?= $track['artist_image'] ?>" class="artist-icon">
                        <span class="artist-name"><?= strtoupper($track['artist_name']) ?></span>
                    </a>
                    <div class="social-links">
                        <?php foreach ($socials as $social): ?>
                        <a href="<?= $social['url'] ?>" class="social-link" target="_blank">
                            <img src="images/<?= $social['icon'] ?>" class="social-icon">
                            <?= strtoupper($social['platform']) ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="song-description-short">
                    <p><?= nl2br(htmlspecialchars($track['description'])) ?></p>
                </div>

                <?php if ($video_type == 'double'): ?>
                <div class="videos-stack">
                    <div class="video-item">
                        <div class="video-label">LEFT FRAME</div>
                        <div class="video-container-half">
                            <video class="video-left-half" autoplay loop muted playsinline>
                                <source src="videos/<?= $track['video'] ?>" type="video/mp4">
                            </video>
                        </div>
                    </div>
                    <div class="video-item">
                        <div class="video-label">RIGHT FRAME</div>
                        <div class="video-container-half">
                            <video class="video-right-half" autoplay loop muted playsinline>
                                <source src="videos/<?= $track['video'] ?>" type="video/mp4">
                            </video>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="video-single">
                    <div class="video-label">OFFICIAL VISUALIZER</div>
                    <div class="video-container-single">
                        <video class="single-video-center" autoplay loop muted playsinline>
                            <source src="videos/<?= $track['video'] ?>" type="video/mp4">
                        </video>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="song-right">
                <div class="lyrics-container">
                    <?php
                    $sections = explode("\n\n", $track['lyrics']);
                    foreach ($sections as $section):
                        $lines = explode("\n", $section);
                        $sectionTitle = '';
                        if (preg_match('/^\[(.*?)\]/', $lines[0], $matches)) {
                            $sectionTitle = $matches[1];
                            array_shift($lines);
                        }
                    ?>
                    <div class="lyric-section">
                        <?php if ($sectionTitle): ?>
                        <div class="section-label"><?= strtoupper($sectionTitle) ?></div>
                        <?php endif; ?>
                        <?php foreach ($lines as $line): ?>
                        <div class="lyric-line"><?= htmlspecialchars($line) ?></div>
                        <?php endforeach; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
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