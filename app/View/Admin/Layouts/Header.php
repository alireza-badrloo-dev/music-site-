<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title><?=$panel_title ?? "ورود به سایت"?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #0f1c2c;
            font-family: 'Vazirmatn', sans-serif;
            color: #fff;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #0d1a2b;
            padding: 1rem;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: 0.75rem 1rem;
            display: block;
            border-radius: 6px;
            transition: all 0.3s;
            margin: 4px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #0b3e67;
            color: #fff;

        }

        .topbar {
            background-color: #143d4c;
            padding: 1rem;
        }

        .card {
            background-color: #1e2a3a;
            color: #fff;
            border: none;

        }

        .card-title {
            font-size: 1.1rem;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <!-- نوار بالایی موبایل با دکمه همبرگری -->
    <nav class="d-md-none navbar navbar-dark bg-dark px-3">
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <span class="navbar-brand">مدیریت موزیک‌فا</span>
    </nav>

    <!-- offcanvas منوی موبایل -->
    <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileSidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">🎵 مدیریت موزیک‌فا</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div class="sidebar">
                <a href="/admin/dashboard"><i class="bi bi-house-door me-2"></i>داشبورد</a>
                <a href="/admin/AddSongs"><i class="bi bi-music-note-beamed me-2"></i>آهنگ‌ها</a>
                <a href="/admin/add-artist"><i class="bi bi-person me-2"></i>خوانندگان</a>
                <a href="/admin/comments"><i class="bi bi-chat-dots me-2"></i>نظرات</a>
                <a href="/admin/logout"><i class="bi bi-box-arrow-right me-2"></i>خروج</a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- سایدبار ثابت برای دسکتاپ -->
            <div class="d-none d-md-block col-md-2 sidebar position-fixed h-100">
                <h5 class="text-white mb-4">🎵 مدیریت موزیک‌فا</h5>
                <a href="/admin/dashboard" class="<?=(is_route("/admin/dashboard")) ? "active" :"" ?>"><i class="bi bi-house-door me-2 "></i>داشبورد</a>
                <a href="/admin/AddSongs" class="<?=(is_route("/admin/AddSongs")) ? "active" :"" ?>"><i class="bi bi-music-note-beamed me-2"></i>آهنگ‌ها</a>
                <a href="/admin/add-artist" class="<?=(is_route("/admin/add-artist")) ? "active" :"" ?>"><i class="bi bi-person me-2"></i>خوانندگان</a>
                <a href="/admin/comments" class="<?=(is_route("/admin/comments")) ? "active" :"" ?>"><i class="bi bi-chat-dots me-2"></i>نظرات</a>
                <a href="/admin/logout"><i class="bi bi-box-arrow-right me-2"></i>خروج</a>
            </div>

            <!-- محتوای اصلی، با فاصله از سایدبار در دسکتاپ -->
            <div class="col-12 col-md-10 ms-md-auto p-0">
                <div class="topbar text-white d-flex justify-content-between align-items-center">
                    <h4 class="m-0"><i class="bi bi-house-door m-2"><?=$panel_title ?? "" ?></i></h4>
                    <span>مدیر: <strong><?= htmlspecialchars($adminName) ?></strong></span>
                </div>