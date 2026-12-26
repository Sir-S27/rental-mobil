<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Rental Mobil</title>
    @include('layouts.styles')
</head>
<body class="bg-body-secondary d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow" style="width: 100%; max-width: 380px">
        <div class="card-header text-center">
            <h3 class="mb-0"><b>Rental</b> Mobil</h3>
        </div>
        <div class="card-body">
            <p class="text-center">Silakan login untuk melanjutkan</p>

            @error('email')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror

            <form action="{{ route('proseslogin') }}" method="POST">
                @csrf
                <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-3" placeholder="Email" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>
</body>
</html>