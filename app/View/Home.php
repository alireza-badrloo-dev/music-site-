<?php
// try {
//   $db = new PDO("mysql:host=localhost;dbname=music;charset=utf8", "root", "");
// } catch (PDOException $e) {
//   die($e->getMessage());
// }

// // شماره صفحه فعلی از آدرس می‌گیریم یا پیش‌فرض 1
// $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;

// // تعداد موزیک‌ها در هر صفحه
// $limit = 5;
// $offset = ($page - 1) * $limit;

// // گرفتن موزیک‌ها برای صفحه جاری با محدودیت و افست
// $query = $db->prepare("SELECT * FROM song WHERE madahi = 0 OR madahi IS NULL ORDER BY time DESC LIMIT :limit OFFSET :offset");
// $query->bindValue(':limit', $limit, PDO::PARAM_INT);
// $query->bindValue(':offset', $offset, PDO::PARAM_INT);
// $query->execute();
// $data = $query->fetchAll();

// // تعداد کل موزیک‌ها برای محاسبه تعداد صفحات
// $totalSongs = $db->query("SELECT COUNT(*) FROM song")->fetchColumn();
// $totalPages = ceil($totalSongs / $limit);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>دانلود آهنگ جدید</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- فونت فارسی -->
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            font-family: "Vazirmatn", sans-serif;
            background-color: #f2f2f2;
        }

        .navbar a {
            color: white;
        }

        .special-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #6c757d;
            color: white;
            padding: 2px 6px;
            font-size: 12px;
            border-radius: 3px;
        }

        .navbar-nav .nav-link {
            margin-left: 10px;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: black !important;
            background-color: #007bff;
            border-radius: 6px;
        }

        .dropdown-toggle::after {
            display: none;
        }

        .img-wrapper {
            height: 150px;
            overflow: hidden;
        }

        .img-wrapper img {
            height: 100%;
            transition: transform 0.3s ease;
        }

        .song-card:hover img {
            transform: scale(1.05);
        }

        .song-card:hover .overlay-text {
            bottom: 50%;
            transform: translateY(50%);
        }

        .song-title {
            transition: opacity 0.3s ease;
        }

        .song-card:hover .song-title {
            opacity: 0;
        }

        .progress {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .progress-bar {
            transition: width 0.2s ease;
        }

        .pagination .page-link {
            color: black;
            border: 1px solid #ddd;
        }

        .pagination .page-link:hover {
            background-color: #f0f0f0;
            color: black;
        }

        .pagination .active .page-link {
            background-color: #0d2a4e;
            border-color: #0d2a4e;
            color: white;
        }

        .pagination .disabled .page-link {
            color: #aaa;
        }

        #a1:hover {
            color: #143d4c !important;
            transition: color 0.3s ease;
        }

        a:hover #box1 {
            background-color: #143d4c !important;
            transition: color 0.3s ease;
        }

        #first {
            background-color: #e1e1e1 !important;
        }


        .navbar .nav-link {
            color: #ffffff !important;
            /* رنگ پیش‌فرض سفید */
            transition: color 0.2s ease;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus,
        .navbar .nav-link.active {
            color: #ffffff !important;
            /* آبی روشن هنگام هاور یا انتخاب */
        }
    </style>

</head>

<body>
    <!-- Navbar -->
    <?php
    require "Layouts/Header.php";
    ?>


    <div class="container">
        <!-- Main Sections -->
        <div class="row mt-4">
            <?php
            require "Layouts/Right-side.php";
            ?>

            <!-- Middle Info Section -->
            <div class="col-lg-6">

                <div class="card text-center p-4 mb-4 custom-info-card">
                    <div class="icon-wrapper mb-3 mx-auto" style="border-radius: 50%;">
                        <img src="/img/music.png" class="img-fluid" alt="موزیک‌فا" />
                    </div>
                    <h5 class="mb-3 text-primary fw-bold fs-4">آهنگ جدید</h5>
                    <p class="text-muted fs-6 lh-lg">
                        آهنگ جدید MP3 | دانلود بهترین موزیک‌های جدید ایرانی با لینک مستقیم و کیفیت بالا از رسانه
                        موزیک‌فا،
                        همراه با
                        متن و کیفیت 320 و 128 هر آهنگ.<br /><br />
                        موزیک‌های معروف خواننده‌های ایرانی در سبک‌های مختلف: <strong>شاد</strong> /
                        <strong>غمگین</strong> /
                        <strong>عاشقانه</strong> / <strong>فول آرشیو</strong> / <strong>پاپ</strong>
                    </p>
                </div>

                <?php

                foreach ($songs as $item) {
                    ?>
                    <div class="d-flex justify-content-between rounded-2 rounded-bottom-0"
                        style="background-color: #0f1c2c">
                        <div>
                            <h5 class="card-header p-2 text-white m-3"><?= htmlspecialchars($item["title"]) ?></h5>
                        </div>

                        <div class="d-flex align-items-center rounded-2 rounded-bottom-0" style="background-color: #162a42">
                            <p class="mt-3 text-white p-2"><?= unixtimestamp_to_shamsi($item["time"], "HH:mm:ss_y/MM/dd") ?>
                            </p>
                        </div>
                    </div>

                    <div class="card  rounded-2 rounded-top-0 shadow-sm bg-light mb-4"
                        style="background-color: #e1e1e1 !important; border: solid #dbdbdb">
                        <div class="row align-items-center p-4">
                            <div class="col-md-8">
                                <p class="mb-1"><?= htmlspecialchars($item["title"]) ?></p>
                                <p class="mb-1"><?= htmlspecialchars($item["summary"]) ?></p>
                            </div>

                            <div class="col-md-4 text-center mt-3 mt-md-0">
                                <img src="/images/<?= $item["image"] ?>" alt="" class="img-fluid rounded shadow-sm" />
                            </div>

                            <div class="text-center my-4">
                                <h5>پخش آنلاین</h5>
                                <audio controls style="width: 100%">
                                    <source src="/songs/<?= $item["nsong"] ?>" type="audio/mpeg">
                                    مرورگر شما از پخش آنلاین پشتیبانی نمی‌کند.
                                </audio>
                            </div>
                        </div>
                        <!-- دکمه ادامه مطلب -->
                        <div class="d-flex justify-content-center align-items-center  text-white  rounded-2 rounded-top-0"
                            style="height: 55px;  background:linear-gradient(90deg,rgb(1, 40, 67) 0%,rgb(1, 40, 65) 100%); width: 100% !important;">
                            <a href="/music/<?= $item["id"] ?>" class="btn fs-4" style="color: white !important;">
                                ادامه مطلب <i class="bi bi-chevron-double-left ms-1"></i>
                            </a>
                        </div>
                    </div>
                <?php } ?>


                <!-- صفحه‌بندی -->
                <nav aria-label="صفحه‌بندی">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= max(1, $currentPage - 1) ?>">قبلی</a>
                        </li>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= ($i == $currentPage) ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= min($totalPages, $currentPage + 1) ?>">بعدی</a>
                        </li>
                    </ul>
                </nav>



            </div>

            <?php
            require "Layouts/Left-side.php";
            ?>

        </div>
    </div>




    <?php
    require "Layouts/Footer.php";
    ?>

</body>


</html>