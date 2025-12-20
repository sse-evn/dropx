<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Password Required</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header"> Password Required</div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">{{ $errors->first('password') }}</div>
                    @endif
                    <form method="POST" action="{{ route('file.password.verify', $uuid) }}">
                        @csrf
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Unlock</button>
                        <a href="{{ url('/') }}" class="btn btn-link d-block text-center mt-2">← Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>