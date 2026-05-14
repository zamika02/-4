<?php
/**
 * Страница подробной информации о виде спорта
 * Получает данные из базы данных по ID
 */

require_once 'script.php';

// Получение ID из URL
$id = $_GET['id'] ?? 0;

// Получение данных о виде спорта
$sport = getSportById($id);

// Если вид спорта не найден
if (!$sport) {
    die('<!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title>Не найдено</title>
        <style>
            body { font-family: sans-serif; text-align: center; padding: 50px; background: #f4f4f4; }
            .error { background: white; padding: 30px; border-radius: 10px; max-width: 500px; margin: 0 auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            h1 { color: #e74c3c; }
            a { color: #3498db; text-decoration: none; }
        </style>
    </head>
    <body>
        <div class="error">
            <h1>❌ Вид спорта не найден</h1>
            <p>Запрашиваемая страница не существует.</p>
            <p><a href="index.php">← Вернуться на главную</a></p>
        </div>
    </body>
    </html>');
}

// Дополнительная информация о видах спорта
$sportInfo = [
    1 => [
        'rules' => '• В команде 11 игроков<br>• Матч длится 90 минут (два тайма по 45 минут)<br>• Запрещено играть руками (кроме вратаря)<br>• Гол засчитывается при полном пересечении мячом линии ворот',
        'equipment' => '• Футбольный мяч (размер 5)<br>• Футбольные бутсы<br>• Щитки<br>• Спортивная форма',
        'history' => 'Современный футбол зародился в Англии в 1863 году с основанием Футбольной ассоциации. Первый чемпионат мира прошёл в 1930 году в Уругвае.',
        'facts' => '• Самый популярный вид спорта в мире<br>• Более 4 миллиардов болельщиков<br>• Чемпионат мира смотрят около 5 миллиардов человек'
    ],
    2 => [
        'rules' => '• В команде 5 игроков на площадке<br>• Матч состоит из 4 четвертей по 10 минут<br>• Цель: забросить мяч в корзину соперника<br>• За бросок с игры 2 очка, из-за трёхочковой линии - 3 очка',
        'equipment' => '• Баскетбольный мяч (размер 7)<br>• Баскетбольные кроссовки<br>• Спортивная форма<br>• Наколенники (по желанию)',
        'history' => 'Баскетбол изобрёл доктор Джеймс Нейсмит в 1891 году в США. Первая официальная игра прошла 21 декабря 1891 года.',
        'facts' => '• НБА - самая популярная баскетбольная лига<br>• Самый высокий игрок в истории - 231 см<br>• Рекорд по очкам в одном матче - 100 очков'
    ],
    3 => [
        'rules' => '• Различные дистанции от 50м до 1500м<br>• Четыре стиля: вольный, на спине, брасс, баттерфляй<br>• Побеждает спортсмен, показавший лучшее время',
        'equipment' => '• Плавки/купальник<br>• Плавательные очки<br>• Шапочка для плавания<br>• Зажим для носа (опционально)',
        'history' => 'Плавание известно с древних времён. Первые соревнования прошли в Великобритании в 1837 году. В программе Олимпийских игр с 1896 года.',
        'facts' => '• Один из самых полезных видов спорта<br>• Развивает все группы мышц<br>• Рекорд мира на 50м вольным стилем - около 20 секунд'
    ]
];

$info = $sportInfo[$id] ?? [
    'rules' => 'Стандартные правила соревнований',
    'equipment' => 'Стандартное спортивное снаряжение',
    'history' => 'Информация уточняется',
    'facts' => 'Интересные факты скоро появятся'
];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($sport['title']) ?> - Подробная информация</title>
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
            max-width: 800px;
            margin: 0 auto;
        }
        
        .back-link {
            display: inline-block;
            color: white;
            text-decoration: none;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            transition: background 0.3s;
        }
        
        .back-link:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .sport-header {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .sport-header h1 {
            color: #667eea;
            font-size: 2.5em;
            margin-bottom: 15px;
        }
        
        .description-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
        }
        
        .info-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .info-section h2 {
            color: #667eea;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .info-section p, .info-section ul {
            color: #555;
            line-height: 1.8;
            font-size: 1.05em;
        }
        
        .info-section ul {
            padding-left: 20px;
        }
        
        .info-section li {
            margin-bottom: 10px;
        }
        
        .date-info {
            text-align: center;
            color: white;
            margin-top: 30px;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">← Назад к списку</a>
        
        <div class="sport-header">
            <h1>🏆 <?= htmlspecialchars($sport['title']) ?></h1>
        </div>
        
        <div class="description-box">
            <h3>📖 Описание:</h3>
            <p><?= nl2br(htmlspecialchars($sport['description'])) ?></p>
        </div>
        
        <div class="info-section">
            <h2>📋 Правила вида спорта</h2>
            <p><?= $info['rules'] ?></p>
        </div>
        
        <div class="info-section">
            <h2>🎽 Необходимое снаряжение</h2>
            <p><?= $info['equipment'] ?></p>
        </div>
        
        <div class="info-section">
            <h2>📚 История возникновения</h2>
            <p><?= $info['history'] ?></p>
        </div>
        
        <div class="info-section">
            <h2>💡 Интересные факты</h2>
            <p><?= $info['facts'] ?></p>
        </div>
        
        <div class="date-info">
            <p>Дата добавления: <?= date('d.m.Y в H:i', strtotime($sport['created_at'])) ?></p>
        </div>
    </div>
</body>
</html>