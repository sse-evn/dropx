<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Файл удалён Dropx</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa, #e4edf9);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1e293b;
        }
        .card {
            width: 100%;
            max-width: 440px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
            text-align: center;
            padding: 40px 30px;
        }
        .icon {
            font-size: 60px;
            margin-bottom: 20px;
            color: #ef4444;
        }
        .code {
            font-size: 80px;
            font-weight: 700;
            color: #ef4444;
            margin: 0 0 16px;
            line-height: 1;
        }
        .message {
            font-size: 22px;
            font-weight: 600;
            margin: 0 0 16px;
            color: #1e293b;
        }
        .description {
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 28px;
        }
        .btn {
            display: inline-block;
            padding: 12px 28px;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            transition: opacity 0.2s;
        }
        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">🗑️</div>
        <div class="code">410</div>
        <div class="message">Файл больше не доступен</div>
        <div class="description">Этот файл был удалён владельцем или автоматически после истечения срока действия.</div>
        <a href="/" class="btn">Вернуться на главную</a>
    </div>
</body>
</html>