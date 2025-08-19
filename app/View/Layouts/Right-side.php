<?php
use App\Model\SongModel;

// گرفتن جدیدترین آهنگ‌ها، محدود به 15
$newestSongs = SongModel::select(['id', 'title']); // فرض بر اینه که مدل SongModel داری
?>

<div class="col-lg-3">
    <div class="mb-4 border border-2 rounded-2" style="border-color: #dbdbdb !important">
        <div class="d-flex align-items-center justify-content-center text-white"
            style="text-align: center; background-color: #e1e1e1; border-bottom: solid 2px #dbdbdb !important;">
            <div
                style="background-image: url(/img/sound.png); background-repeat: no-repeat; background-size: cover; width: 64px; height: 64px; margin-left: 8px;">
            </div>
            <h6 class="fw-bold m-0" style="color: black">جدیدترین آهنگ‌ها</h6>
        </div>

        <ul class="list-group list-group-flush" style="background-color: #e1e1e1 !important">
            <?php foreach ($newestSongs as $item): ?>
                <li class="list-group-item" id="first">
                    <div class="d-flex" style="border-bottom: 1px solid #d6d6d6 !important; width: 100%;">
                        <a id="a1" href="/final/public/music/<?= $item['id'] ?>"
                            class="d-flex align-items-center nav-link p-1">
                            <div id="box1" class="me-2"
                                style="width: 8px; height: 10px; background-color: #d6d6d6; border-radius: 4px;"></div>
                            <?= htmlspecialchars($item["title"]) ?>
                        </a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>