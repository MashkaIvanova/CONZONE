<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: signin.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'CHAMPOCHA';
$avatar = $_SESSION['avatar'] ?? 'userwomen.png';

$stmt = $pdo->prepare("
    SELECT t.*, a.title as album_title, ar.name as artist_name, ar.image as artist_image
    FROM favorites f
    JOIN tracks t ON f.track_id = t.id
    JOIN albums a ON t.album_id = a.id
    JOIN artists ar ON a.artist_id = ar.id
    WHERE f.user_id = ?
    ORDER BY f.created_at DESC
");
$stmt->execute([$user_id]);
$favorites = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CONZONE | FAVORITES</title>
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
            <a href="account.php" class="user-info">
                <img src="images/<?= $avatar ?>" class="user-avatar" alt="avatar">
                <span class="username"><?= htmlspecialchars($username) ?></span>
            </a>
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

    <div class="account-two-columns">
        <div class="account-left-card">
            <div class="account-menu-buttons">
                <a href="account.php" class="account-btn">ACCOUNT</a>
                <a href="favorites.php" class="account-btn active">FAVORITES</a>
                <a href="settings.php" class="account-btn">SETTINGS</a>
            </div>
        </div>

        <div class="account-right-card favorites-card">
            <div class="favorites-content">
                <?php if (empty($favorites)): ?>
                <div class="no-favorites" style="text-align: center; padding: 50px;">
                    <p>You haven't added any favorites yet.</p>
                    <p>Browse tracks and click ❤️ to add them here!</p>
                </div>
                <?php else: ?>
                <div class="favorites-list">
                    <?php foreach ($favorites as $track): ?>
                    <a href="track.php?slug=<?= $track['slug'] ?>" class="favorite-item">
                        <div class="favorite-info">
                            <div class="favorite-label">LYRICS</div>
                            <div class="favorite-name"><?= htmlspecialchars($track['title']) ?></div>
                            <div class="favorite-artist"><?= htmlspecialchars($track['artist_name']) ?> — <?= htmlspecialchars($track['album_title']) ?></div>
                        </div>
                        <div class="favorite-img">
                            <img src="images/<?= $track['artist_image'] ?>" alt="<?= $track['title'] ?>">
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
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