<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Файл загружен Dropx</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f4ff, #e6eefc);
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
            max-width: 480px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(67, 97, 238, 0.15);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(to right, #4cc9f0, #4361ee);
            color: white;
            padding: 20px;
            text-align: center;
            font-weight: 600;
            font-size: 18px;
        }
        .card-body {
            padding: 24px;
            text-align: center;
        }
        .alert {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .input-group {
            display: flex;
            margin-bottom: 20px;
        }
        .form-control {
            flex: 1;
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 12px 0 0 12px;
            font-size: 14px;
            outline: none;
        }
        .btn-copy {
            padding: 12px 16px;
            background: #4361ee;
            color: white;
            border: none;
            border-radius: 0 12px 12px 0;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-copy:hover {
            background: #3a0ca3;
        }
        .qr-code {
            max-width: 200px;
            margin: 16px 0;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .btn {
            display: block;
            width: 100%;
            padding: 14px;
            margin: 10px 0;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            font-size: 16px;
        }
        .btn-success {
            background: #10b981;
            color: white;
        }
        .btn-outline {
            background: transparent;
            border: 2px solid #e2e8f0;
            color: #475569;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">Файл успешно загружен!</div>
        <div class="card-body">
            <div class="alert">
                Ссылка действует до: <strong>{{ $file->expires_at->format('d.m.Y H:i') }}</strong>
            </div>

            <p class="fw-bold">Ссылка для скачивания:</p>
            <div class="input-group">
                <input type="text" class="form-control" value="{{ url('/f/' . $file->uuid) }}" readonly onclick="this.select()">
                <button class="btn-copy" onclick="copyLink()">Скопировать</button>
            </div>

            <p class="fw-bold mt-4">Или отсканируйте QR-код:</p>
            <img src="data:image/png;base64,{{ base64_encode($qrCode) }}" alt="QR Code" class="qr-code">

            <a href="{{ route('file.download', $file->uuid) }}" class="btn btn-success">Скачать файл</a>
            <a href="{{ url('/') }}" class="btn btn-outline">Загрузить ещё</a>
        </div>
    </div>

    <script>
        function copyLink() {
            navigator.clipboard.writeText('{{ url('/f/' . $file->uuid) }}')
                .then(() => {
                    const btn = document.querySelector('.btn-copy');
                    btn.textContent = 'Скопировано!';
                    setTimeout(() => btn.textContent = 'Скопировать', 2000);
                });
        }
    </script>
</body>
</html>