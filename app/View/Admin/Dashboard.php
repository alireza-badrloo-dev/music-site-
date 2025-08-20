<?php
require "Layouts/Header.php"
    ?>



<div class="container py-4">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5 class="card-title">تعداد آهنگ‌ها</h5>
                <p class="fs-4"><?= number_format($songCount) ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5 class="card-title">خواننده‌ها</h5>
                <p class="fs-4"><?= number_format($artistCount) ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5 class="card-title">نظرات ثبت‌شده</h5>
                <p class="fs-4"><?= number_format($commentCount) ?></p>
            </div>
        </div>
    </div>

    <div class="mt-5">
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
        <h5 class="mb-3">🎵 لیست کامل آهنگ‌ها</h5>
        <div class="table-responsive">

            <table class="table table-dark table-bordered table-striped text-center">
                <thead>
                    <tr>
                        <th>شناسه</th>
                        <th>عنوان آهنگ</th>
                        <th>خواننده</th>
                        <th>تاریخ</th>
                        <th>عملیات</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($songs as $song): ?>
                        <tr>
                            <td><?= $song['id'] ?></td>
                            <td><?= htmlspecialchars($song['title']) ?></td>
                            <td><?= htmlspecialchars($song['artist_name'] ?? 'ناشناس') ?></td>
                            <td><?= unixtimestamp_to_shamsi($song["time"], "HH:mm:ss_y/MM/dd") ?></td>
                            <td>
                                <a href="/admin/edit-song/<?= $song['id'] ?>" class="btn btn-sm btn-warning"><i
                                        class="bi bi-pencil-square"></i></a>
                                <a href="/admin/delete-song/<?= $song['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('حذف شود؟');"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- صفحه‌بندی -->
        <nav aria-label="صفحه‌بندی">
            <ul class="pagination justify-content-center mt-4">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= max(1, $page - 1) ?>">قبلی</a>
                </li>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= ($i === $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= min($totalPages, $page + 1) ?>">بعدی</a>
                </li>
            </ul>
        </nav>
    </div>
</div>


</div>
</div>
</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</html>