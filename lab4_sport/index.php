<?php
/**
 * Главная страница сайта о спорте
 * Отображает список видов спорта и форму обратной связи
 */

// Подключение скрипта с функциями работы с БД
require_once 'script.php';

$status_msg = '';

// Обработка отправки формы обратной связи
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        if (saveFeedback($name, $email, $message)) {
            $status_msg = '<div class="success">✓ Сообщение успешно сохранено в базе данных!</div>';
        } else {
            $status_msg = '<div class="error">✗ Ошибка при сохранении. Попробуйте позже.</div>';
        }
    } else {
        $status_msg = '<div class="error">✗ Пожалуйста, заполните все поля формы.</div>';
    }
}

// Получение списка видов спорта из базы данных
$sports = getSportsList();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Спортивный портал - Популярные виды спорта</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
            padding: 20px;
        }
        
        header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        header p {
            font-size: 1.2em;
            opacity: 0.9;
        }
        
        .sports-list {
            margin-bottom: 40px;
        }
        
        .sport-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .sport-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        
        .sport-card h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 1.5em;
        }
        
        .sport-card p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .sport-card a {
            color: #764ba2;
            text-decoration: none;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .sport-card a:hover {
            text-decoration: underline;
        }
        
        .contact-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .contact-section h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 1.8em;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        
        form label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        
        form input,
        form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        
        form input:focus,
        form textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        form textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        form button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        form button:hover {
            transform: scale(1.05);
        }
        
        footer {
            text-align: center;
            color: white;
            margin-top: 40px;
            padding: 20px;
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🏆 Спортивный портал</h1>
            <p>Узнайте больше о популярных видах спорта</p>
        </header>

        <main>
            <section class="sports-list">
                <h2 style="color: white; margin-bottom: 20px; text-align: center;">Популярные виды спорта</h2>
                
                <?php foreach ($sports as $sport): ?>
                    <div class="sport-card">
                        <h3><?= htmlspecialchars($sport['title']) ?></h3>
                        <p><?= htmlspecialchars($sport['description']) ?></p>
                        <a href="item.php?id=<?= $sport['id'] ?>">
                            Подробнее о виде спорта →
                        </a>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="contact-section">
                <h2>📝 Форма обратной связи</h2>
                
                <?= $status_msg ?>
                
                <form method="POST" action="">
                    <label for="name">Ваше имя:</label>
                    <input type="text" id="name" name="name" required placeholder="Введите ваше имя">
                    
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required placeholder="example@mail.ru">
                    
                    <label for="message">Сообщение:</label>
                    <textarea id="message" name="message" required placeholder="Введите ваше сообщение..."></textarea>
                    
                    <button type="submit">Отправить сообщение</button>
                </form>
            </section>
        </main>

        <footer>
            <p>&copy; 2026 Спортивный портал. Лабораторная работа №4</p>
        </footer>
    </div>
</body>
</html>