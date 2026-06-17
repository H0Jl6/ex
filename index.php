<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Главная</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>🚌 Пассажирам.РФ</h1>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <p>Добро пожаловать, <?= $_SESSION['login'] ?></p>
            <a href="dashboard.php">Личный кабинет</a>
            <?php if($_SESSION['login'] == 'Admin26'): ?>
                <a href="admin.php">Админ панель</a>
            <?php endif; ?>
            <a href="logout.php">Выйти</a>
        <?php else: ?>
            <a href="login.php">Вход</a>
            <a href="register.php">Регистрация</a>
        <?php endif; ?>
    </div>
</body>
</html>