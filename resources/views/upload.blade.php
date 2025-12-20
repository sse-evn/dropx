<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dropx Загрузить файл</title>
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
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(to right, #4361ee, #3a0ca3);
            color: white;
            padding: 20px;
            text-align: center;
            font-weight: 600;
            font-size: 18px;
        }
        .card-body {
            padding: 24px;
        }
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 15px;
        }
        .form-control, .form-select {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            outline: none;
        }
        .form-control:focus, .form-select:focus {
            border-color: #4361ee;
        }
        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .info-text {
            text-align: center;
            margin-top: 20px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.4;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">Загрузить файл</div>
        <div class="card-body">
            <form action="{{ route('file.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label class="form-label">Файл</label>
                <input type="file" name="file" class="form-control" required>

                <label class="form-label">Срок жизни файла</label>
                <select name="expiration" class="form-select" required>
                    <option value="1h">1 час</option>
                    <option value="24h">24 часа</option>
                    <option value="7d">7 дней</option>
                </select>

                <label class="form-label">Макс. количество скачиваний (опционально)</label>
                <input type="number" name="max_downloads" class="form-control" min="1" max="100" placeholder="Например: 5">

                <label class="form-label">Пароль для скачивания (мин. 4 символа)</label>
                <input type="password" name="password" class="form-control" placeholder="••••">

                <label class="form-label">Email для уведомления</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com">

                <button type="submit" class="btn">Отправить файл</button>
            </form>
            <p class="info-text">Файлы автоматически удаляются после истечения срока или лимита скачиваний</p>
        </div>
    </div>
</body>
</html>
