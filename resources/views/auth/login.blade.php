<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | LaporPak</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #2563eb, #16a34a);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0,0,0,.15);
        }
    </style>
</head>
<body>

<div class="card login-card p-4">
    <div class="card-body">

        <h3 class="text-center fw-bold mb-1">Login</h3>
        <p class="text-center text-muted mb-4">
            Masuk ke sistem LaporPak
        </p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="email@example.com"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="••••••••"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 mt-2">
                Login
            </button>
        </form>
        <div class="text-center mt-4 text-muted">
    <small>Hubungi admin untuk membuat akun</small>
</div>


    </div>
</div>

</body>
</html>
