<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Файл загружен Dropx</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 24px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        .header {
            text-align: center;
            margin-bottom: 24px;
        }
        .logo {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin: 0;
        }
        .success-text {
            color: #0f766e;
            font-weight: 600;
            font-size: 18px;
            margin-top: 8px;
        }
        .info-box {
            background: #f1f5f9;
            padding: 16px;
            border-radius: 12px;
            margin: 20px 0;
            font-size: 15px;
        }
        .link-display {
            background: #eef2ff;
            padding: 14px;
            border-radius: 10px;
            font-family: monospace;
            font-size: 14px;
            word-break: break-all;
            color: #4338ca;
            text-align: center;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            text-align: center;
            margin: 20px 0;
            transition: opacity 0.2s;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .footer {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            margin-top: 30px;
            line-height: 1.4;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="logo">Dropx</h1>
            <p class="success-text">Ваш файл успешно загружен</p>
        </div>

        <p><strong>Файл:</strong> {{ $file->filename }}</p>
        <p><strong>Ссылка действует до:</strong> {{ $file->expires_at->format('d.m.Y H:i') }}</p>

        <p>Скачать файл можно по ссылке:</p>
        <div class="link-display">
            {{ url('/f/' . $file->uuid) }}
        </div>

        <a href="{{ url('/f/' . $file->uuid) }}" class="btn">Скачать файл</a>

        <div class="footer">
            <p>Это письмо сгенерировано автоматически. Не отвечайте на него.</p>
            <p>&copy; {{ date('Y') }} Dropx — временный файлообменник</p>
        </div>
    </div>
</body>
</html>