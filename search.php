<?php
session_start();
require_once 'config/database.php';

$is_logged_in = isset($_SESSION['user_id']);
$username = $_SESSION['username'] ?? '';
$avatar = $_SESSION['avatar'] ?? 'userwomen.png';

$query = $_GET['q'] ?? '';
$results = [];

if (strlen($query) >= 2) {
    $searchTerm = "%$query%";
    
    // Поиск по трекам
    $stmt = $pdo->prepare("
        SELECT 'track' as type, t.id, t.title, t.slug, ar.name as artist_name, a.title as album_title
        FROM tracks t
        JOIN albums a ON t.album_id = a.id
        JOIN artists ar ON a.artist_id = ar.id
        WHERE t.title LIKE ? OR t.lyrics LIKE ?
        LIMIT 10
    ");
    $stmt->execute([$searchTerm, $searchTerm]);
    $tracks = $stmt->fetchAll();
    
    // Поиск по артистам
    $stmt = $pdo->prepare("
        SELECT 'artist' as type, id, name as title, slug, NULL as artist_name, NULL as album_title
        FROM artists
        WHERE name LIKE ?
        LIMIT 5
    ");
    $stmt->execute([$searchTerm]);
    $artists = $stmt->fetchAll();
    
    // Поиск по альбомам
    $stmt = $pdo->prepare("
        SELECT 'album' as type, a.id, a.title, a.slug, ar.name as artist_name, NULL as album_title
        FROM albums a
        JOIN artists ar ON a.artist_id = ar.id
        WHERE a.title LIKE ?
        LIMIT 5
    ");
    $stmt->execute([$searchTerm]);
    $albums = $stmt->fetchAll();
    
    // Объединяем результаты
    $results = array_merge($tracks, $artists, $albums);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CONZONE | Search: <?= htmlspecialchars($query) ?></title>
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
                <input type="text" id="main-search" placeholder="Search lyrics and more..." value="<?= htmlspecialchars($query) ?>">
                <div class="search-results-dropdown" id="search-dropdown">
                    <div class="result-block">
                        <div class="result-header"><span class="res-label">ARTIST</span><div class="res-line"></div></div>
                        <div class="res-value">JPEGMAFIA</div>
                    </div>
                    <div class="result-block">
                        <div class="result-header"><span class="res-label">LYRICS</span><div class="res-line"></div></div>
                        <div class="res-value">‘Kingdom Hearts Key’</div>
                    </div>
                    <div class="result-block">
                        <div class="result-header"><span class="res-label">GENRES</span><div class="res-line"></div></div>
                        <div class="res-value">Alternative hip-hop</div>
                    </div>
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

    <div class="search-results-page">
        <div class="search-header">
            <h1>Search results for "<?= htmlspecialchars($query) ?>"</h1>
            <p class="search-count">Found <?= count($results) ?> results</p>
        </div>

        <?php if (empty($results) && strlen($query) >= 2): ?>
        <div class="no-results">
            <p>No results found for "<?= htmlspecialchars($query) ?>".</p>
            <p>Try different keywords or check your spelling.</p>
        </div>
        <?php elseif (strlen($query) < 2): ?>
        <div class="no-results">
            <p>Enter at least 2 characters to search.</p>
        </div>
        <?php else: ?>
        <div class="search-results-list">
            <?php foreach ($results as $item): ?>
                <?php if ($item['type'] == 'track'): ?>
                <a href="track.php?slug=<?= $item['slug'] ?>" class="search-result-item">
                    <div class="result-icon">🎵</div>
                    <div class="result-info">
                        <div class="result-title"><?= htmlspecialchars($item['title']) ?></div>
                        <div class="result-meta"><?= htmlspecialchars($item['artist_name']) ?> — <?= htmlspecialchars($item['album_title']) ?></div>
                    </div>
                </a>
                <?php elseif ($item['type'] == 'artist'): ?>
                <a href="artist.php?slug=<?= $item['slug'] ?>" class="search-result-item">
                    <div class="result-icon">👤</div>
                    <div class="result-info">
                        <div class="result-title"><?= htmlspecialchars($item['title']) ?></div>
                        <div class="result-meta">Artist</div>
                    </div>
                </a>
                <?php elseif ($item['type'] == 'album'): ?>
                <a href="album.php?slug=<?= $item['slug'] ?>" class="search-result-item">
                    <div class="result-icon">💿</div>
                    <div class="result-info">
                        <div class="result-title"><?= htmlspecialchars($item['title']) ?></div>
                        <div class="result-meta">Album by <?= htmlspecialchars($item['artist_name']) ?></div>
                    </div>
                </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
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
    
    input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && input.value.trim().length > 0) {
            window.location.href = 'search.php?q=' + encodeURIComponent(input.value.trim());
        }
    });
</script>
</body>
</html>