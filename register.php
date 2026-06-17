<?php
session_start();
$error = '';

if($_POST) {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    
    // Простая проверка
    if(strlen($login) < 6) {
        $error = 'Логин минимум 6 символов';
    } elseif(strlen($password) < 8) {
        $error = 'Пароль минимум 8 символов';
    } else {
        // Подключение к БД
        $conn = new mysqli('localhost', 'root', '', 'test');
        
        // Проверка логина
        $result = $conn->query("SELECT id FROM users WHERE login='$login'");
        if($result->num_rows > 0) {
            $error = 'Логин занят';
        } else {
            // Добавление
            $conn->query("INSERT INTO users (login, password, full_name, phone, email) 
                          VALUES ('$login', '$password', '$full_name', '$phone', '$email')");
            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['login'] = $login;
            header('Location: dashboard.php');
            exit();
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Регистрация</h2>
        <?php if($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="login" placeholder="Логин (мин 6)" required>
            <input type="password" name="password" placeholder="Пароль (мин 8)" required>
            <input type="text" name="full_name" placeholder="ФИО" required>
            <input type="text" name="phone" placeholder="Телефон" required>
            <input type="email" name="email" placeholder="Email" required>
            <button type="submit">Зарегистрироваться</button>
        </form>
        <a href="login.php">Уже есть аккаунт?</a>
    </div>
</body>
</html>