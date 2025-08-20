<?php
$adminName = $_SESSION['MyAdminAuth']['name'] ?? 'ناشناس';
?>

<?php
require "Layouts/Header.php"
?>

                <div class="container py-4">
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success"><?= $_SESSION['success'];
                        unset($_SESSION['success']); ?></div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger"><?= $_SESSION['error'];
                        unset($_SESSION['error']); ?></div>
                    <?php endif; ?>

                    <div class="card p-3 shadow-sm">
                        <form method="post" class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="artist_name" class="form-label text-white">نام خواننده جدید</label>
                                <input type="text" class="form-control" id="artist_name" name="artist_name" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                                <button type="submit" name="add_artist" class="btn btn-success w-100">
                                    <i class="bi bi-plus-circle"></i> افزودن خواننده
                                </button>
                            </div>
                        </form>

                        <h5 class="card-title">لیست خواننده‌ها</h5>
                        <div class="table-responsive">
                            <table class="table table-dark table-bordered table-striped text-center">
                                <thead>
                                    <tr>
                                        <th>شناسه</th>
                                        <th>نام خواننده</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($artists as $artist): ?>
                                        <tr>
                                            <td><?= $artist['id'] ?></td>
                                            <td><?= htmlspecialchars($artist['name']) ?></td>
                                            <td>
                                                <a href="?delete=<?= $artist['id'] ?>" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('آیا از حذف این خواننده مطمئن هستید؟');">
                                                    حذف <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($artists)): ?>
                                        <tr>
                                            <td colspan="3">هیچ خواننده‌ای یافت نشد.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>