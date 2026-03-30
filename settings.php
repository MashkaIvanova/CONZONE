<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: signin.php');
    exit;
}

$username = $_SESSION['username'] ?? 'CHAMPOCHA';
$avatar = $_SESSION['avatar'] ?? 'userwomen.png';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CONZONE | SETTINGS</title>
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
                <a href="favorites.php" class="account-btn">FAVORITES</a>
                <a href="settings.php" class="account-btn active">SETTINGS</a>
            </div>
        </div>

        <div class="account-right-card settings-card">
            <div class="settings-content">
                <div class="settings-list">
                    <a href="#" class="settings-item">
                        <span class="settings-text">EDIT PERSONAL INFORMATION</span>
                        <span class="settings-arrow">→</span>
                    </a>
                    <a href="#" class="settings-item">
                        <span class="settings-text">PUSH NOTIFICATIONS</span>
                        <span class="settings-arrow">→</span>
                    </a>
                    <a href="#" class="settings-item">
                        <span class="settings-text">CHANGE LOGIN METHODS</span>
                        <span class="settings-arrow">→</span>
                    </a>
                    <a href="#" class="settings-item">
                        <span class="settings-text">SUPPORT</span>
                        <span class="settings-arrow">→</span>
                    </a>
                    <a href="logout.php" class="settings-item exit-item">
                        <span class="settings-text">EXIT</span>
                        <span class="settings-arrow">→</span>
                    </a>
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