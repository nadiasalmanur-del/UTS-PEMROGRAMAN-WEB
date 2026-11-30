```php
<?php
// Tidak memerlukan koneksi database untuk login demo
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Four Time Logistik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'DM Sans', sans-serif;
        }

        body {
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: #0b1e35;
            padding: 17px 0;
        }

        .navbar-brand {
            color: white;
            font-weight: 800;
        }

        .navbar-brand span {
            color: #42b4e8;
        }

        .login-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 15px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: white;
            padding: 38px;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(15, 42, 68, .08);
        }

        .login-icon {
            font-size: 48px;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
        }

        .btn-login {
            background: #239dd5;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
        }

        .btn-login:hover {
            background: #1685b9;
            color: white;
        }

        footer {
            background: #091a2d;
            color: #bdcad7;
            padding: 22px 10px;
            font-size: 12px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a href="index.php" class="navbar-brand">
            FOUR TIME <span>LOGISTIK.</span>
        </a>
        <a href="index.php" class="btn btn-outline-light btn-sm">
            ← Kembali ke Beranda
        </a>
    </div>
</nav>

<div class="login-wrapper">
    <div class="login-card">

        <div class="text-center mb-4">
            <div class="login-icon">🔐</div>
            <h3 class="fw-bold mt-2">Login Account</h3>
            <p class="text-secondary small">
                Masuk ke Dashboard Four Time Logistik
            </p>
        </div>

        <form id="loginForm">

            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">Username</label>
                <input type="text" id="username" class="form-control" placeholder="Masukkan username">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input type="password" id="password" class="form-control" placeholder="Masukkan password">
            </div>

            <div id="message" class="small mb-3"></div>

            <button type="submit" class="btn btn-login w-100">
                Login
            </button>

        </form>

        <div class="text-center mt-4 small">
            Belum punya akun?
            <a href="register.php" class="text-decoration-none fw-bold">Daftar</a>
        </div>

    </div>
</div>

<footer class="text-center">
    <div class="container">
        @Copyright by 24552011044_NADIA SALMA NURHIDAYAH, TIF RP24E CNS
    </div>
</footer>

<script>
document.getElementById("loginForm").addEventListener("submit", function(event) {
    event.preventDefault();

    let username = document.getElementById("username").value.trim();
    let password = document.getElementById("password").value;
    let message = document.getElementById("message");

    // Validasi menggunakan IF
    if (username === "" || password === "") {
        message.innerHTML = "<span class='text-danger'>Username dan password wajib diisi!</span>";
    }
    else if (
        (username === "nadia" && password === "fourtime123") ||
        (username === "amalia" && password === "fourtime111")
    ) {
        message.innerHTML = "<span class='text-success'>Login berhasil! Mengalihkan ke dashboard...</span>";

        setTimeout(function() {
            window.location.href = "menu.php";
        }, 1000);
    }
    else {
        message.innerHTML = "<span class='text-danger'>Username atau password salah!</span>";
    }
});
</script>

</body>
</html>
```