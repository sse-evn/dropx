<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DropMeFile – Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Загрузи что то</div>
                <div class="card-body">
                    <form action="{{ route('file.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Файл</label>
                            <input type="file" name="file" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Срок жизни</label>
                            <select name="expiration" class="form-select" required>
                                <option value="1h">1 час</option>
                                <option value="24h">24 часа</option>
                                <option value="7d">7 дня</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Макс разрешенный загрузок</label>
                            <input type="number" name="max_downloads" class="form-control" min="1" max="100">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Пароль макс 4 значение</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Отправка собщ на почту</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Отправить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>