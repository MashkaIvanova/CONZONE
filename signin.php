<?php
session_start();
require_once 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
    $stmt->execute([$email, $email]);
    $user = $stmt->fetch();
    
if ($user && $password == $user['password']) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['avatar'] = $user['avatar'];  // 👈 ДОБАВЬ ЭТУ СТРОКУ
    header('Location: index.php');
    exit;
} else {
        $error = 'Invalid email/username or password';
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CONZONE | SIGN IN</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">

<header class="auth-header">
    <div class="capsule-left">
        <a href="index.php" class="formula-text">LYRICS</a>
        <div class="nav-divider"></div>
        <a href="artists.php" class="formula-text">ARTISTS</a>
        <div class="nav-divider"></div>
        <a href="genres.php" class="formula-text">GENRES</a>
    </div>
    <div class="logo-mid">
        <a href="index.php"><img src="images/conzone.jpg" alt="CONZONE"></a>
    </div>
    <div class="capsule-right">
        <div class="search-bar" style="position: relative;">
            <img src="images/search.png" class="search-icon-mini" alt="search">
            <input type="text" id="main-search" placeholder="Search lyrics & more">
            <div class="search-results-dropdown" id="search-dropdown">
                <div class="result-block"><div class="result-header"><span class="res-label">ARTIST</span><div class="res-line"></div></div><div class="res-value">JPEGMAFIA</div></div>
                <div class="result-block"><div class="result-header"><span class="res-label">LYRICS</span><div class="res-line"></div></div><div class="res-value">‘Kingdom Hearts Key’</div></div>
                <div class="result-block"><div class="result-header"><span class="res-label">GENRES</span><div class="res-line"></div></div><div class="res-value">Alternative hip-hop</div></div>
            </div>
        </div>
        <div class="nav-divider"></div>
        <a href="signup.php" class="formula-text">SIGN UP</a>
    </div>
</header>

<main class="auth-main">
    <h1>SIGN IN</h1>

    <div class="social-btns">
        <button class="soc-box"><img src="images/tg.png" alt="Telegram" class="soc-icon"></button>
        <button class="soc-box"><img src="images/vk.png" alt="VK" class="soc-icon"></button>
        <button class="soc-box"><img src="images/wh.png" alt="WhatsApp" class="soc-icon"></button>
    </div>

    <p class="mail-hint">YOU CAN SIGN IN WITH YOUR EMAIL</p>

    <?php if ($error): ?>
    <p style="color: #ff6b6b; margin-bottom: 15px;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form class="auth-form" method="POST">
        <input type="text" class="auth-input" name="email" placeholder="EMAIL OR USERNAME" required>
        <input type="password" class="auth-input" name="password" placeholder="PASSWORD" required>
        <a href="recovery.php" class="forgot">Forgot your password?</a>
        <button type="submit" class="submit-btn formula-text" style="font-size: 16px; padding: 12px 35px;">SIGN IN</button>
    </form>

    <p class="auth-footer-text">
        DON'T HAVE AN ACCOUNT? <a href="signup.php" style="color: #fff; font-weight: bold;">SIGN UP</a>
    </p>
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