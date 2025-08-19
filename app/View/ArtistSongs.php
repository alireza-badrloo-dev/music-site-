<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>آهنگ‌های <?= htmlspecialchars($artist['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="/css/style.css">
    <style>
        body {
            font-family: 'Vazirmatn', sans-serif;
            background-color: #f2f2f2;
        }

        .card {
            background-color: #e1e1e1 !important;
            border: solid #dbdbdb;
        }

        .navbar .nav-link {
            color: #fff !important;
            transition: color 0.2s ease;
        }

        .navbar .nav-link:hover {
            color: #ccc !important;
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
            <div class=" col-lg-6">
                <div class="card text-center p-4 mb-4 custom-info-card">
                    <div class="icon-wrapper mb-3 mx-auto" style="border-radius: 50%;">
                        <img src="/img/music.png" class="img-fluid" alt="موزیک‌فا" />
                    </div>
                    
                    <h4 class="text-center text-primary fw-bold">آهنگ‌های <?= htmlspecialchars($artist['name']) ?>
                    </h4>
                </div>
 
                <?php if (empty($songs)): ?>
                    <div class="alert alert-warning">هیچ آهنگی برای این خواننده ثبت نشده است.</div>
                <?php else:

                    foreach ($songs as $item): ?>
                        <div class="d-flex justify-content-between rounded-2 rounded-bottom-0"
                            style="background-color: #0f1c2c">
                            <div>
                                <h5 class="card-header p-2 text-white m-3"><?= htmlspecialchars($item["title"]) ?></h5>
                            </div>
                            <div class="d-flex align-items-center rounded-2" style="background-color: #162a42">
                                <p class="mt-3 text-white p-2">
                                    <?= unixtimestamp_to_shamsi($item["time"], "HH:mm:ss_y/MM/dd") ?>
                                </p>
                            </div>
                        </div>

                        <div class="card rounded-2 rounded-top-0 shadow-sm mb-4">
                            <div class="row align-items-center p-4">
                                <div class="col-md-8">
                                    <p class="mb-1"><?= htmlspecialchars($item["title"]) ?></p>
                                    <p class="mb-1"><?= htmlspecialchars($item["summary"]) ?></p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <img src="/images/<?= $item["image"] ?>" class="img-fluid rounded shadow-sm" alt="cover" />
                                </div>

                                <div class="text-center my-4">
                                    <h5>پخش آنلاین</h5>
                                    <audio controls style="width: 100%">
                                        <source src="/songs/<?= $song["nsong"] ?>" type="audio/mpeg"> مرورگر شما
                                        از پخش آنلاین پشتیبانی نمی‌کند.
                                    </audio>
                                </div>
                            </div>

                            <div class="d-flex justify-content-center align-items-center text-white rounded-2 rounded-top-0"
                                style="height: 55px; background:linear-gradient(90deg,rgb(1, 40, 67) 0%,rgb(1, 40, 65) 100%)">
                                <a href="/final/public/music/<?= $item['id'] ?>" class="btn fs-4 text-white">
                                    ادامه مطلب <i class="bi bi-chevron-double-left ms-1"></i>
                                </a>

                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <!-- صفحه‌بندی -->
                <nav aria-label="صفحه‌بندی">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link"
                                href="/final/public/artist/<?= $artist_id ?>?page=<?= max(1, $page - 1) ?>">قبلی</a>

                        </li>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link"
                                    href="/final/public/artist/<?= $artist_id ?>?page=<?= $i ?>"><?= $i ?></a>

                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                            <a class="page-link"
                                href="/final/public/artist/<?= $artist_id ?>?page=<?= min($totalPages, $page + 1) ?>">بعدی</a>

                        </li>
                    </ul>
                </nav>





            </div>
            <?php
            require "Layouts/left-side.php";
            ?>


        </div>
    </div>


    <?php
    require "Layouts/Footer.php";
    ?>



</body>

</html>