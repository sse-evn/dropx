<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>File Ready</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"> File uploaded</div>
                <div class="card-body text-center">
                    <p>Share this link:</p>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" value="{{ url('/f/' . $file->uuid) }}" readonly onclick="this.select()">
                        <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText('{{ url('/f/' . $file->uuid) }}')">Copy</button>
                    </div>

                    <p>Or scan QR code:</p>
                    <img src="data:image/png;base64,{{ base64_encode($qrCode) }}" alt="QR Code" class="img-fluid mb-4">

                    <a href="{{ route('file.download', $file->uuid) }}" class="btn btn-success">⬇ Download Now</a>
                    <a href="{{ url('/') }}" class="btn btn-secondary mt-2">Upload Another</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>