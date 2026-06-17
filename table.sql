-- Полностью удаляем старые таблицы
DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS users;

-- Создаем users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    full_name VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100)
);

-- Создаем applications (без DEFAULT)
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    transport VARCHAR(50),
    date VARCHAR(20),
    status VARCHAR(20)
);

-- Добавляем админа
INSERT INTO users (login, password, full_name, phone, email) 
VALUES ('Admin26', 'Demo20', 'Администратор', '000', 'admin@mail.ru');

-- Добавляем пользователя
INSERT INTO users (login, password, full_name, phone, email) 
VALUES ('user', '12345678', 'Иванов Иван', '111', 'user@mail.ru');

-- Добавляем заявки (указываем статус явно)
INSERT INTO applications (user_id, transport, date, status) 
VALUES (2, 'Автобус', '2026-07-01', 'Новая');

INSERT INTO applications (user_id, transport, date, status) 
VALUES (2, 'Трамвай', '2026-07-15', 'Идет обучение');