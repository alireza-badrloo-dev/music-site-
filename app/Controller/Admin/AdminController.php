<?php


namespace App\Controller\Admin;

use App\Model\AdminModel;
use App\Model\ArtistModel;
use App\Model\CommentModel;
use App\Model\SongModel;
use Core\Controller;

class AdminController extends Controller
{
    public function login()
    {
        view("/Admin/Login");
    }
    public function dashboard()
    {
        // نام مدیر
        $adminName = $_SESSION['MyAdminAuth']['name'] ?? 'ناشناس';

        // تعداد کل
        $songCount = \App\Model\SongModel::countAll();
        $artistCount = \App\Model\ArtistModel::countAll();
        $commentCount = \App\Model\CommentModel::countAll();

        // صفحه‌بندی آهنگ‌ها
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
        $limit = 10;
        $totalSongs = $songCount;
        $totalPages = ceil($totalSongs / $limit);
        $panel_title = "داشبورد";
        $songs = \App\Model\SongModel::getSongsByPage($page, $limit);
        // محاسبه offset
        $offset = ($page - 1) * $limit;

        // گرفتن آهنگ‌ها با نام خواننده
        $songs = SongModel::getSongsWithArtist($limit, $offset);

        // ارسال به ویو
        view("/Admin/Dashboard", compact(
            "adminName",
            "songCount",
            "artistCount",
            "commentCount",
            "songs",
            "page",
            "totalPages",
            "panel_title"
        ));
    }


    public function logout()
    {
        $_SESSION["MyAdminAuth"] = null;
        unset($_SESSION["MyAdminAuth"]);
        redirect("/admin");
    }

    public function auth()
    {
        if (isset($_POST["email"]) and !empty($_POST["email"]) and isset($_POST["password"]) and !empty($_POST["password"])) {
            $admin = AdminModel::find_by_email($_POST["email"]);
            if ($admin and password_verify($_POST["password"], $admin["password"])) {
                AdminModel::update($admin["id"], ["last_login" => time(), "last_ip" => ip()]);
                $_SESSION["MyAdminAuth"] = $admin;
                redirect("/admin/dashboard");
            } else {
                $_SESSION["fail"] = "اطلاعات کاربری اشتباه است";
                redirect("/admin");
            }
        } else {
            $_SESSION["fail"] = "تکمیل کردن کلیه موارد الزامی است";
            redirect("/admin");

        }


    }
    // صفحه افزودن آهنگ
    public function AddSongs()
    {
        // گرفتن لیست خواننده‌ها
        $artists = ArtistModel::getAll();

        // اگر فرم ارسال شده
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // اعتبارسنجی فیلدها
            $title = $_POST['title'] ?? '';
            $nmusic = $_POST['nmusic'] ?? '';
            $artistId = (int) ($_POST['artist_id'] ?? 0);
            $summary = $_POST['summary'] ?? '';
            $isFeatured = isset($_POST['is_featured']) ? (int) $_POST['is_featured'] : 0;
            $madahi = isset($_POST['madahi']) ? (int) $_POST['madahi'] : 0;

            $cover = $_FILES['cover'] ?? null;
            $file = $_FILES['file'] ?? null;

            if (!$title || !$nmusic || !$artistId || !$summary || !$cover || !$file) {
                $_SESSION['song_message'] = [
                    'type' => 'danger',
                    'text' => 'تکمیل همه فیلدها الزامی است'
                ];
                header('Location: /admin/AddSongs');
                exit;
            }

            // آپلود فایل‌ها
            $coverExt = strtolower(pathinfo($cover['name'], PATHINFO_EXTENSION));
            $coverName = time() . "_cover." . $coverExt;

            $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $fileName = time() . "_music." . $fileExt;

            if (!in_array($coverExt, ['jpg', 'jpeg', 'png'])) {
                $_SESSION['song_message'] = ['type' => 'danger', 'text' => 'پسوند تصویر غیر مجاز است'];
            } elseif (!in_array($fileExt, ['mp3', 'wav', 'ogg'])) {
                $_SESSION['song_message'] = ['type' => 'danger', 'text' => 'پسوند فایل صوتی غیر مجاز است'];
            } elseif ($cover['size'] > 2_000_000) {
                $_SESSION['song_message'] = ['type' => 'danger', 'text' => 'حجم تصویر بیش از 2MB است'];
            } elseif ($file['size'] > 20_000_000) {
                $_SESSION['song_message'] = ['type' => 'danger', 'text' => 'حجم فایل صوتی بیش از 20MB است'];
            } else {
                move_uploaded_file($cover['tmp_name'], __DIR__ . '/../../../public/images/' . $coverName);
                move_uploaded_file($file['tmp_name'], __DIR__ . '/../../../public/songs/' . $fileName);

                $data = [
                    'title' => $title,
                    'nmusic' => $nmusic,
                    'artist_id' => $artistId,
                    'summary' => $summary,
                    'image' => $coverName,
                    'nsong' => $fileName,
                    'is_featured' => $isFeatured,
                    'madahi' => $madahi,
                    'time' => time()

                ];

                if (SongModel::create($data)) {
                    $_SESSION['song_message'] = ['type' => 'success', 'text' => 'آهنگ با موفقیت افزوده شد'];
                } else {
                    $_SESSION['song_message'] = ['type' => 'danger', 'text' => 'خطا در ذخیره در پایگاه داده'];
                }
            }

            // ریدایرکت به صفحه خود فرم
            header('Location: /admin/AddSongs');
            exit;
        }

        // نمایش ویو
        view('Admin/AddSongs', ['artists' => $artists, "panel_title" => "آهنگ ها"]);
    }

    public function addArtist()
    {


        $adminName = $_SESSION['admin_name'] ?? 'ناشناس';

        // حذف خواننده
        if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
            if (\App\Model\ArtistModel::delete($_GET['delete'])) {
                $_SESSION['success'] = "خواننده با موفقیت حذف شد";
            } else {
                $_SESSION['error'] = "خطا در حذف خواننده";
            }
            header("Location: /admin/add-artist");
            exit;
        }

        // افزودن خواننده
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['artist_name']))) {
            $name = trim($_POST['artist_name']);
            if (\App\Model\ArtistModel::add($name)) {
                $_SESSION['success'] = "خواننده با موفقیت اضافه شد";
            } else {
                $_SESSION['error'] = "خطا در افزودن خواننده";
            }
            header("Location: /admin/add-artist");
            exit;
        }

        $artists = \App\Model\ArtistModel::getAll();

        view('Admin/AddArtist', [
            'adminName' => $adminName,
            'artists' => $artists,
            "panel_title" => "خوانندگان"

        ]);
    }

    public function comments()
    {
        $adminName = $_SESSION['MyAdminAuth']['name'] ?? 'ناشناس';

        // گرفتن همه نظرات همراه با نام آهنگ
        $comments = CommentModel::getAllWithSong();

        // ارسال به ویو
        view('Admin/Comments', [
            'adminName' => $adminName,
            'comments' => $comments,
            "panel_title" => "نظرات"
        ]);
    }

    public function deleteComment($id)
    {
        if (\App\Model\CommentModel::delete($id)) {
            $_SESSION['success'] = "نظر با موفقیت حذف شد";
        } else {
            $_SESSION['error'] = "خطا در حذف نظر";
        }
        redirect("/admin/comments");
    }

    public function editSong($id = null)
    {
        $songModel = new \App\Model\SongModel();

        // گرفتن اطلاعات آهنگ قدیمی
        $oldSong = $songModel->find($id);
        if (!$oldSong) {
            die("آهنگ موردنظر یافت نشد");
        }

        // گرفتن لیست خواننده‌ها برای dropdown
        $artistModel = new \App\Model\ArtistModel();
        $artists = $artistModel->getAllArtists();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            // ذخیره تغییرات
            $result = $songModel->updateSong($id, $_POST, $_FILES, $oldSong);

            if ($result) {
                $_SESSION['success'] = "آهنگ با موفقیت ویرایش شد";
            } else {
                $_SESSION['error'] = "خطا در ذخیره تغییرات";
            }

            header("Location: /admin/edit-song/$id");
            exit;
        }

        // نمایش فرم ویرایش
        view("admin/EditSong", [
            "song" => $oldSong,
            "artists" => $artists
        ]);
    }

    public function deleteSong($id)
    {
        $song = \App\Model\SongModel::find($id);

        if (!$song) {
            $_SESSION['error'] = "آهنگ یافت نشد!";
            header("Location: /admin/dashboard");
            exit;
        }

        $deleted = \App\Model\SongModel::delete($id); // فرض می‌کنیم متد delete در SongModel هست
        if ($deleted) {
            $_SESSION['success'] = "آهنگ با موفقیت حذف شد.";
        } else {
            $_SESSION['error'] = "خطا در حذف آهنگ!";
        }

        header("Location: /admin/dashboard");
        exit;
    }




}