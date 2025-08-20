<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ورود | مدیریت سایت موزیک</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <!-- فونت فارسی -->
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Vazirmatn', sans-serif;
            background: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1500&q=80') no-repeat center center fixed;
            background-size: cover;
            background-color: #cfe2ff;
            backdrop-filter: blur(3px);
            min-height: 100vh;
        }

        .login-card {
            background-color: rgba(240, 248, 255, 0.85);
            /* AliceBlue با شفافیت */
            color: #0d6efd;
            /* آبی بوت‌استرپ */
            border-radius: 15px;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 0 20px rgba(13, 110, 253, 0.4);
        }

        .form-control {
            background-color: #e7f1ff;
            border: 1px solid #0d6efd;
            color: #0d6efd;
            transition: background-color 0.3s ease;
        }

        .form-control:focus {
            background-color: #d0e4ff;
            color: #0a58ca;
            box-shadow: 0 0 5px #0d6efd;
            border-color: #0a58ca;
        }

        .form-label {
            color: #0a58ca;
            font-weight: 600;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #0a58ca;
        }

        .login-icon {
            font-size: 50px;
            color: #0d6efd;
            margin-bottom: 15px;
        }

        .input-group-text {
            background-color: #cfe2ff;
            border: 1px solid #0d6efd;
            color: #0d6efd;
        }

        .alert {
            font-size: 14px;
            color: #842029;
            background-color: #f8d7da;
            border-color: #f5c2c7;
            margin-bottom: 15px;
            border-radius: 5px;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

    <div class="card p-4 shadow login-card">
        <div class="text-center">
            <i class="fas fa-headphones-alt login-icon"></i>
            <h4 class="mb-4">ورود به پنل مدیریت</h4>
        </div>
        <?php
        if (isset($_SESSION["fail"]) and !empty($_SESSION["fail"])) {
            ?>
            <div class="alert alert_danger"><?= $_SESSION["fail"] ?></div>
            <?php
            unset($_SESSION["fail"]);
        }

        ?>
        <form action="/admin/auth" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">ایمیل</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" />
                </div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">رمز عبور</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" id="password" placeholder="******" />
                </div>
            </div>
            <div class="d-grid">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                <button type="submit" name="submit" class="btn btn-primary">ورود</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>