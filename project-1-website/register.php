```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Four Time Logistik</title>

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

        .register-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 15px;
        }

        .register-card {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(15, 42, 68, .08);
        }

        .form-control {
            padding: 11px;
            border-radius: 8px;
        }

        .btn-register {
            background: #239dd5;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
        }

        .btn-register:hover {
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
            ← Beranda
        </a>
    </div>
</nav>

<div class="register-wrapper">
    <div class="register-card">

        <div class="text-center mb-4">
            <div style="font-size:45px">📝</div>
            <h3 class="fw-bold mt-2">Create Account</h3>
            <p class="text-secondary small">
                Daftar akun Four Time Logistik
            </p>
        </div>

        <form id="registerForm">

            <div class="mb-3">
                <label class="form-label fw-semibold" for="fullname">Nama Lengkap</label>
                <input type="text" id="fullname" class="form-control" placeholder="Masukkan nama lengkap">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" for="email">Email</label>
                <input type="email" id="email" class="form-control" placeholder="Masukkan email">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" for="username">Username</label>
                <input type="text" id="username" class="form-control" placeholder="Buat username">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" for="password">Password</label>
                <input type="password" id="password" class="form-control" placeholder="Buat password">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" for="confirmPassword">Konfirmasi Password</label>
                <input type="password" id="confirmPassword" class="form-control" placeholder="Ulangi password">
            </div>

            <div id="message" class="small mb-3"></div>

            <button type="submit" class="btn btn-register w-100">
                Daftar Sekarang
            </button>

        </form>

        <div class="text-center mt-4 small">
            Sudah punya akun?
            <a href="login.php" class="text-decoration-none fw-bold">Login</a>
        </div>

    </div>
</div>

<footer class="text-center">
    <div class="container">
        @Copyright by 24552011044_NADIA SALMA NURHIDAYAH, TIF RP24E CNS
    </div>
</footer>

<script>
document.getElementById("registerForm").addEventListener("submit", function(event) {
    event.preventDefault();

    let fullname = document.getElementById("fullname").value.trim();
    let email = document.getElementById("email").value.trim();
    let username = document.getElementById("username").value.trim();
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirmPassword").value;
    let message = document.getElementById("message");

    // Validasi menggunakan IF
    if (fullname === "" || email === "" || username === "" || password === "" || confirmPassword === "") {
        message.innerHTML = "<span class='text-danger'>Semua kolom wajib diisi!</span>";
    }
    else if (password.length < 6) {
        message.innerHTML = "<span class='text-danger'>Password minimal 6 karakter!</span>";
    }
    else if (password !== confirmPassword) {
        message.innerHTML = "<span class='text-danger'>Konfirmasi password tidak cocok!</span>";
    }
    else {
        message.innerHTML = "<span class='text-success'>Validasi berhasil! Formulir pendaftaran siap diproses.</span>";
    }
});
</script>

</body>
</html>
```