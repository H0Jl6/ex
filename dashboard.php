<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'test');
$user_id = $_SESSION['user_id'];
$applications = $conn->query("SELECT * FROM applications WHERE user_id=$user_id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Личный кабинет</h2>
        <p>Пользователь: <?= $_SESSION['login'] ?></p>
        
        <h3>Мои заявки</h3>
        <?php if($applications->num_rows > 0): ?>
            <table border="1">
                <tr>
                    <th>Транспорт</th>
                    <th>Дата</th>
                    <th>Статус</th>
                </tr>
                <?php while($row = $applications->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['transport'] ?></td>
                    <td><?= $row['date'] ?></td>
                    <td><?= $row['status'] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>Заявок нет</p>
        <?php endif; ?>
        
        <a href="index.php">Главная</a>
        <a href="logout.php">Выйти</a>
    </div>
</body>
</html>