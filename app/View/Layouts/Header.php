<nav class="navbar navbar-expand-lg shadow-sm sticky-top p-3 
" style="background-color: #0f1c2c !important">
    <div class="container">
        <div class="d-flex justify-content-center align-items-center me-2">
            <a class="justify-content-center align-items-center" href="#">
                <img src="/img/music.png" alt="index.php" style="width: 48px; height: 48px" />
            </a>
            <span class="ms-1 me-3" style="font-size: larger; color: #007bff">موزیکفا</span>
        </div>

        <button style="background-color: white !important" class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/#home">آهنگ‌های جدید</a>
                </li>
                <li class="nav-item"><a class="nav-link" href="/featured">اهنگ های ویژه</a></li>
                <li class="nav-item"><a class="nav-link" href="/madahi">مداحی</a></li>
                <li class="nav-item"><a class="nav-link" href="#">ریمیکس</a></li>
            </ul>

            <form class="d-flex me-3" role="search" method="GET" action="/search">
                <input name="q" class="form-control form-control-sm" type="search" placeholder="جستجو..." <?= htmlspecialchars($query ?? '') ?>
                    aria-label="Search" />
                <button class="btn btn-warning btn-sm ms-2" type="submit"
                    style="background-color: #007bff !important; border-color: #007bff !important;">
                    <i class="bi bi-search fs-6" style="color: white !important"></i>
                </button>
            </form>



        </div>
    </div>
</nav>

<div class="container">
    <!-- Navbar -->

    <?php
    use App\Model\SongModel;

    $headerSongs = SongModel::getFeaturedSongs();
    ?>
    <div class="mt-4">
        <!-- فقط در حالت نمایش دسکتاپ -->
        <div class="d-none d-xl-grid song-grid-xl">
            <?php foreach ($headerSongs as $item): ?>
                <div class="song-card position-relative" tabindex="0" role="button"
                    aria-label="<?= htmlspecialchars($item["name"]) ?> - <?= htmlspecialchars($item["song"]) ?>">

                    <!-- تصویر آهنگ -->
                    <a href="/final/public/music/<?= $item['id']?>" class="text-decoration-none">
                        <img src="/images/<?= htmlspecialchars($item["image"]) ?>" alt="آهنگ" class="w-100 rounded" />

                        <!-- نشان ویژه -->
                        <span class="badge-special">آهنگ ویژه</span>

                        <!-- اطلاعات روی تصویر -->
                        <div class="info-overlay text-white text-center p-2">
                            <div class="song-title fw-bold "><?= htmlspecialchars($item["song"]) ?></div>
                            <div class="song-artist small"><?= htmlspecialchars($item["name"]) ?></div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>