<?php
session_start();
require_once 'config/database.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        // В реальном проекте здесь отправка email с ссылкой на сброс пароля
        $success = 'Password reset link has been sent to your email.';
    } else {
        $error = 'Email not found in our system.';
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONZONE | PASSWORD RECOVERY</title>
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
        <a href="signin.php" class="formula-text">SIGN IN</a>
        <div class="nav-divider"></div>
        <a href="signup.php" class="formula-text">SIGN UP</a>
    </div>
</header>

<main class="auth-main">
    <div class="recovery-title">
        <h1 class="pass-line">PASSWORD</h1>
        <h1 class="rec-line">RECOVERY</h1>
    </div>

    <p class="mail-hint">YOU CAN RECOVER PASSWORDS HERE</p>

    <?php if ($error): ?>
    <p style="color: #ff6b6b; margin-bottom: 15px;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    
    <?php if ($success): ?>
    <p style="color: #4caf50; margin-bottom: 15px;"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form class="auth-form" method="POST">
        <input type="email" class="auth-input" name="email" placeholder="EMAIL" required>
        <button type="submit" class="submit-btn formula-text reset-btn-font" style="width: 100%;">RESET PASSWORD</button>
    </form>

    <p class="auth-footer-text">
        REMEMBERED YOUR PASSWORD? <a href="signin.php" style="color: #fff; font-weight: bold;">SIGN IN</a>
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