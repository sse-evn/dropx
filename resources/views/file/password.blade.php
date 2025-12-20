<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Требуется пароль Dropx</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #fdf2f8, #fce7f3);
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
            max-width: 420px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(192, 38, 115, 0.15);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(to right, #f72585, #b5179e);
            color: white;
            padding: 20px;
            text-align: center;
            font-weight: 600;
            font-size: 18px;
        }
        .card-body {
            padding: 24px;
        }
        .alert {
            background: #ffebee;
            color: #c62828;
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .form-control {
            width: 100%;
            padding: 14px;
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-control:focus {
            border-color: #f72585;
        }
        .btn {
            width: 100%;
            padding: 14px;
            background: #f72585;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn:hover {
            background: #d1126a;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #7e22ce;
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">Требуется пароль</div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert">{{ $errors->first('password') }}</div>
            @endif

            <form method="POST" action="{{ route('file.password.verify', $uuid) }}">
                @csrf
                <input type="password" name="password" class="form-control" placeholder="Введите пароль" required autofocus>
                <button type="submit" class="btn">Разблокировать</button>
                <a href="{{ url('/') }}" class="back-link">Вернуться к загрузке</a>
            </form>
        </div>
    </div>
</body>
</html>