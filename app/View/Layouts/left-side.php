<?php
use App\Model\ArtistModel;

// گرفتن لیست خوانندگان (مثلاً همه)
$artists = ArtistModel::select(['id', 'name']); // فرض بر اینه که مدل ArtistModel داری
?>

<div class="col-lg-3">
    <div class="mb-4 rounded-4" style="background-color: #0f1c2c !important">
        <div
            class="d-flex justify-content-center align-items-center card-header p-2 col text-white border-bottom border-2 text-center">
            <div style="background-image: url(/img/mic.png); background-size: cover; height: 48px; width: 48px;"></div>
            <h5 class="m-2">
                لیست خوانندگان
                <br />
                Singer List
            </h5>
        </div>

        <div class="row px-3 pt-2">
            <ul class="list-unstyled row row-cols-2 g-1 m-1">
                <?php foreach ($artists as $item): ?>
                    <li class="col text-white" style="font-size: 14px">
                        <a class="d-flex align-items-center nav-link text-white text-wrap"
                           href="/artist/<?= $item['id'] ?>">
                            <div class="me-1"
                                 style="background-color: #acadae; width: 4px; height: 8px; border-radius: 3px;"></div>
                            <?= htmlspecialchars($item['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
