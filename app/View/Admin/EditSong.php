<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>ویرایش آهنگ | موزیک‌فا</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white p-4">
    <div class="container">
        <h3 class="mb-4">ویرایش آهنگ: <?= htmlspecialchars($song['title']) ?></h3>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['success'] ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?= $_SESSION['error'] ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">عنوان آهنگ</label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($song['title']) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">اسم آهنگ (فایل)</label>
                <input type="text" name="nmusic" class="form-control" value="<?= htmlspecialchars($song['nmusic']) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">خواننده</label>
                <select name="artist_id" class="form-select">
                    <?php foreach ($artists as $artist): ?>
                        <option value="<?= $artist['id'] ?>" <?= ($artist['id'] == $song['artist_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($artist['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">فایل تصویر جدید</label>
                <input type="file" name="cover" class="form-control">
                <small>فعلی: <?= $song['image'] ?></small>
            </div>

            <div class="col-md-12">
                <label class="form-label">توضیحات</label>
                <textarea name="summary" class="form-control"
                    rows="3"><?= htmlspecialchars($song['summary']) ?></textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">فایل آهنگ جدید</label>
                <input type="file" name="file" class="form-control">
                <small>فعلی: <?= $song['nsong'] ?></small>
            </div>

            <div class="col-md-3">
                <label class="form-label">ویژه</label>
                <input type="checkbox" name="is_featured" <?= ($song['is_featured']) ? 'checked' : '' ?>>
            </div>

            <div class="col-md-3">
                <label class="form-label">مداحی</label>
                <input type="checkbox" name="madahi" <?= ($song['madahi']) ? 'checked' : '' ?>>
            </div>

            <div class="col-12">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
                <a href="/admin/dashboard" class="btn btn-secondary">بازگشت</a>
            </div>
        </form>
    </div>
</body>

</html>