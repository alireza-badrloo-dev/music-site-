<?php
require "Layouts/Header.php"
    ?>



<div class="container py-4">
    <?php if (empty($comments)): ?>
        <div class="alert alert-warning text-center">هیچ نظری ثبت نشده است.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark table-bordered table-hover text-center">
                <thead>
                    <tr>
                        <th>نام</th>
                        <th>نظر</th>
                        <th>زمان</th>
                        <th>آهنگ</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($comments as $comment): ?>
                        <tr>
                            <td><?= htmlspecialchars($comment['name']) ?></td>
                            <td><?= nl2br(htmlspecialchars($comment['message'])) ?></td>
                            <td><?= unixtimestamp_to_shamsi($comment["time"], "HH:mm:ss_y/MM/dd") ?></td>
                            <td>
                                <a href="/music/<?= $comment['song_id'] ?>" class="text-info" target="_blank">
                                    <?= htmlspecialchars($comment['song_title'] ?? 'ناشناخته') ?>
                                </a>
                            </td>
                            <td>
                                <a href="/admin/delete-comment/<?= $comment['id'] ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('آیا از حذف این نظر مطمئن هستید؟')">
                                    حذف
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>