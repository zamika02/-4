<?php
/**
 * Скрипт подключения к базе данных и работы с ней
 * Лабораторная работа №4
 */

/**
 * Функция подключения к базе данных MySQL
 * @return PDO объект подключения
 */
function getDB() {
    $host = 'localhost';
    $db   = 'sports_site';
    $user = 'root';
    $pass = '';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e) {
        die("Ошибка подключения к базе данных: " . $e->getMessage());
    }
}

/**
 * Функция получения списка всех видов спорта
 * @return array массив с данными о видах спорта
 */
function getSportsList() {
    $pdo = getDB();
    $stmt = $pdo->query("SELECT * FROM sports_items ORDER BY id ASC");
    return $stmt->fetchAll();
}

/**
 * Функция получения одного вида спорта по ID
 * @param int $id идентификатор вида спорта
 * @return array|null данные о виде спорта
 */
function getSportById($id) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM sports_items WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Функция сохранения данных из формы обратной связи
 * @param string $name имя пользователя
 * @param string $email email
 * @param string $message текст сообщения
 * @return bool результат выполнения
 */
function saveFeedback($name, $email, $message) {
    $pdo = getDB();
    $sql = "INSERT INTO contact_form (full_name, email, message) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$name, $email, $message]);
}
?>