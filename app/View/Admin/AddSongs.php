<?php
// app/View/Admin/AddSongs.php

use App\Model\ArtistModel;

// فرض: session از قبل در کنترلر شروع شده
$adminName = $_SESSION['MyAdminAuth']['name'] ?? 'ناشناس';

// گرفتن لیست خواننده‌ها از مدل
$artists = ArtistModel::getAll();

?>
<?php
require "Layouts/Header.php"
?>

                <div class="p-4">
                    <!-- Alert پیام‌ها -->
                    <?php if (isset($_SESSION['song_message'])): ?>
                        <div class="alert alert-<?= $_SESSION['song_message']['type'] ?> alert-dismissible fade show"
                            role="alert">
                            <?= htmlspecialchars((string) $_SESSION['song_message']['text']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['song_message']); ?>
                    <?php endif; ?>

                    <!-- فرم افزودن آهنگ -->
                    <form action="/admin/AddSongs" method="POST" enctype="multipart/form-data"
                        class="row g-3 text-white bg-dark p-3 rounded shadow-sm">
                        <div class="col-md-4">
                            <label for="title" class="form-label">عنوان آهنگ</label>
                            <input type="text" class="form-control" id="title" name="title">
                        </div>

                        <div class="col-md-4">
                            <label for="nmusic" class="form-label">اسم آهنگ</label>
                            <input type="text" class="form-control" id="nmusic" name="nmusic">
                        </div>

                        <div class="col-md-4">
                            <label for="artist_id" class="form-label">خواننده</label>
                            <select class="form-select" name="artist_id" id="artist_id">
                                <option value="">-- انتخاب کنید --</option>
                                <?php foreach ($artists as $artist): ?>
                                    <option value="<?= $artist['id'] ?>"><?= htmlspecialchars((string) $artist['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="cover" class="form-label">تصویر آهنگ (کاور)</label>
                            <input type="file" class="form-control" id="cover" name="cover">
                        </div>

                        <div class="col-md-12">
                            <label for="summary" class="form-label">توضیحات آهنگ</label>
                            <textarea class="form-control" id="summary" name="summary" rows="3"
                                placeholder="توضیحی درباره آهنگ بنویسید..."></textarea>
                        </div>

                        <div class="col-md-12">
                            <label for="file" class="form-label">فایل آهنگ</label>
                            <input type="file" class="form-control" id="file" name="file">
                        </div>

                        <div class="col-md-4">
                            <label for="is_featured" class="form-label">آیا این آهنگ ویژه باشد؟</label>
                            <select class="form-select" id="is_featured" name="is_featured">
                                <option value="0">خیر</option>
                                <option value="1">بله</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="madahi" class="form-label">آیا این آهنگ مداحی است؟</label>
                            <select class="form-select" id="madahi" name="madahi">
                                <option value="0">خیر</option>
                                <option value="1">بله</option>
                            </select>
                        </div>

                        <div class="col-12 text-end">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                            <button type="submit" name="submit" class="btn btn-success">
                                <i class="bi bi-plus-circle me-1"></i>افزودن آهنگ
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>