<?php
session_start();
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $avatar = $_POST['avatar'] ?? 'userwomen.png';
    
    // Проверка на существование пользователя
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    
    if ($stmt->fetch()) {
        $error = 'Username or email already exists';
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, avatar) VALUES (?, ?, ?, ?)");
        
        if ($stmt->execute([$username, $email, $password, $avatar])) {
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['avatar'] = $avatar;
            header('Location: index.php');
            exit;
        } else {
            $error = 'Registration failed. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>CONZONE | SIGN UP</title>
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
    </div>
</header>

<main class="auth-main">
    <h1>SIGN UP</h1>

    <div class="social-btns">
        <button class="soc-box"><img src="images/tg.png" alt="Telegram" class="soc-icon"></button>
        <button class="soc-box"><img src="images/vk.png" alt="VK" class="soc-icon"></button>
        <button class="soc-box"><img src="images/wh.png" alt="WhatsApp" class="soc-icon"></button>
    </div>

    <p class="mail-hint">YOU CAN SIGN UP WITH YOUR EMAIL</p>

    <?php if ($error): ?>
    <p style="color: #ff6b6b; margin-bottom: 15px;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    
    <?php if ($success): ?>
    <p style="color: #4caf50; margin-bottom: 15px;"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form class="auth-form" method="POST">
        <input type="text" class="auth-input" name="username" placeholder="USERNAME" required>
        <input type="email" class="auth-input" name="email" placeholder="EMAIL" required>
        <input type="password" class="auth-input" name="password" placeholder="PASSWORD" required>
        
        <!-- ВЫБОР АВАТАРА -->
        <div class="avatar-selection">
            <button type="button" class="avatar-box" data-avatar="usermen.png">
                <img src="images/usermen.png" class="white-icon" alt="male">
            </button>
            <button type="button" class="avatar-box" data-avatar="userwomen.png">
                <img src="images/userwomen.png" class="white-icon" alt="female">
            </button>
        </div>
        <input type="hidden" name="avatar" id="avatar" value="userwomen.png">
        
        <button type="submit" class="submit-btn formula-text" style="font-size: 16px; padding: 12px 35px;">SIGN UP</button>
    </form>
    
    <p class="auth-footer-text">
        ALREADY HAVE AN ACCOUNT? <a href="signin.php" style="color: #fff; font-weight: bold;">SIGN IN</a>
    </p>
</main>

<script>
    // Поиск
    const input = document.getElementById('main-search');
    const dropdown = document.getElementById('search-dropdown');
    
    if (input && dropdown) {
        input.addEventListener('input', () => {
            if (input.value.length > 0) {
                dropdown.classList.add('show');
            } else {
                dropdown.classList.remove('show');
            }
        });
        
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.search-bar')) {
                dropdown.classList.remove('show');
            }
        });
        
        input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && input.value.trim().length > 0) {
                window.location.href = 'search.php?q=' + encodeURIComponent(input.value.trim());
            }
        });
    }
    
    // ПОДСВЕТКА КНОПОК АВАТАРА ПРИ КЛИКЕ (ОСТАЕТСЯ)
    document.addEventListener('DOMContentLoaded', function() {
        const avatarBtns = document.querySelectorAll('.avatar-box');
        const avatarInput = document.getElementById('avatar');
        
        if (avatarBtns.length && avatarInput) {
            // При клике подсвечиваем выбранную
            avatarBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Убираем подсветку со всех
                    avatarBtns.forEach(b => b.classList.remove('active'));
                    // Подсвечиваем текущую
                    this.classList.add('active');
                    // Сохраняем выбор
                    avatarInput.value = this.getAttribute('data-avatar');
                });
            });
        }
    });
</script>
</body>
</html>