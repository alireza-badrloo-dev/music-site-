<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <title><?=$song["title"] ?? "دانلود موزیک"?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="/css/style.css" />
    <style>
        /* استایل‌های شما */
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
        }
    </style>
</head>

<body>
    <?php
    require "Layouts/Header.php";
    ?>
    <div class="container">
        <div class="row mt-4">
            <?php
            require "Layouts/Right-side.php";
            ?>
            <div class="col-lg-6 mb-3">
                <div class="d-flex justify-content-between rounded-4 rounded-bottom-0"
                    style="background-color: #0f1c2c">
                    <div>
                        <h5 class="card-header p-2 text-white m-3">
                            <?= htmlspecialchars($song["title"]) ?>
                        </h5>
                    </div>

                    <div class="d-flex align-items-center rounded-4 rounded-bottom-0" style="background-color: #162a42">
                        <p class="mt-3 text-white p-2">
                            <?= unixtimestamp_to_shamsi($song["time"], "HH:mm:ss_y/MM/dd") ?>
                        </p>
                    </div>
                </div>
                <div class="container rounded-4 rounded-top-0 p-4" style="
            background-color: #e1e1e1;
            border: solid 2px #dbdbdb !important;
          ">
                    <div class="text-center mb-4">
                        <img src="/images/<?= $song["image"] ?>" class="img-fluid rounded shadow-sm"
                            style="max-width: 300px;" alt="<?= $song["title"] ?>">
                    </div>

                    <h6 class="lead text-center">
                        <?= $song["summary"] ?>
                    </h6>

                    <div class="d-flex justify-content-center gap-3 my-4">
                        <a download href="/songs/<?= $song["nsong"] ?>" class="btn text-white"
                            style="background-color: #0d2a4e">دانلود کیفیت 320</a>
                        <a href="" class="btn" style="border: solid 2px #0d2a4e; color: #0d2a4e" ;>دانلود کیفیت 128</a>
                    </div>

                    <div class="text-center my-4">
                        <h5>پخش آنلاین</h5>
                        <audio controls style="width: 100%">
                            <source src="/songs/<?= $song["nsong"] ?>" type="audio/mpeg"> مرورگر شما
                            از پخش آنلاین پشتیبانی نمی‌کند.
                        </audio>
                    </div>

                    <?php if (!empty($song["lyrics"])): ?>
                        <div class="bg-light p-3 rounded mt-4">
                            <h6>متن آهنگ:</h6>
                            <pre class="mt-3"><?= htmlspecialchars($item["lyrics"]) ?></pre>
                        </div>
                    <?php endif; ?>

                    <!-- کامنت‌ها -->
                    <div class="container my-3">
                        <div class="card shadow-sm p-4" style="background-color: #0f1c2c">
                            <h5 class="mb-4 text-primary">نظرات کاربران</h5>
                            <?php
                            // نمایش alert بعد از ثبت
                            if (isset($_SESSION["success"])) {
                                echo '<div class="alert alert-success">' . $_SESSION["success"] . '</div>';
                                unset($_SESSION["success"]);
                            }
                            if (isset($_SESSION["fail"])) {
                                echo '<div class="alert alert-danger">' . $_SESSION["fail"] . '</div>';
                                unset($_SESSION["fail"]);
                            }

                            $song_id = $song['id'] ?? 0;
                            ?>

                            <!-- فرم ثبت نظر -->
                            <form action="/music/add-comment" method="POST">
                                <input type="hidden" name="song_id" value="<?= $song_id ?>">
                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <label class="form-label text-white">نام شما:</label>
                                        <input type="text" class="form-control" name="name">
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="form-label text-white">ایمیل شما:</label>
                                        <input type="text" class="form-control" name="email">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-white">متن نظر:</label>
                                    <textarea class="form-control" name="message" rows="3"></textarea>
                                </div>
                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                <button type="submit" class="btn btn-primary">ارسال نظر</button>
                            </form>

                            <!-- نمایش نظرات -->
                            <h5 class="mt-4 text-white">نظرات کاربران (<?= count($comments) ?>)</h5>
                            <ul class="list-unstyled">
                                <?php foreach ($comments as $comment): ?>
                                    <li class="mb-2 p-3 rounded rounded-2" style="background-color:#f0f0f0;">
                                        <strong><?= htmlspecialchars($comment['name']) ?></strong>
                                        <small><?= unixtimestamp_to_shamsi($song["time"], "HH:mm:ss_y/MM/dd") ?></small>
                                        <p><?= nl2br(htmlspecialchars($comment['message'])) ?></p>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                        </div>
                    </div>


                </div>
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