<?php
session_start();
if($_SESSION['login'] != 'Admin26') {
    header('Location: index.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'test');
$applications = $conn->query("SELECT a.*, u.login FROM applications a JOIN users u ON a.user_id=u.id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Админ панель</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Панель администратора</h2>
        
        <h3>Все заявки</h3>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Пользователь</th>
                <th>Транспорт</th>
                <th>Дата</th>
                <th>Статус</th>
            </tr>
            <?php while($row = $applications->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['login'] ?></td>
                <td><?= $row['transport'] ?></td>
                <td><?= $row['date'] ?></td>
                <td><?= $row['status'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        
        <a href="index.php">Главная</a>
    </div>
</body>
</html>