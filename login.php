<?php
session_start();
$error = '';

if($_POST) {
    $login = $_POST['login'];
    $password = $_POST['password'];
    
    $conn = new mysqli('localhost', 'root', '', 'test');
    $result = $conn->query("SELECT * FROM users WHERE login='$login' AND password='$password'");
    
    if($row = $result->fetch_assoc()) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['login'] = $row['login'];
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Неверный логин или пароль';
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Вход</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Вход</h2>
        <?php if($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="login" placeholder="Логин" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit">Войти</button>
        </form>
        <a href="register.php">Нет аккаунта?</a>
    </div>
</body>
</html>