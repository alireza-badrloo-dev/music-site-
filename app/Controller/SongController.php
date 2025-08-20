<?php
namespace App\Controller;

use App\Model\SongModel;
use App\Model\ArtistModel;

class SongController
{
    public function index()
    {
        session_start();
        if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
            header("Location: /admin/login");
            exit;
        }

        $adminName = $_SESSION['admin_name'] ?? 'ناشناس';
        $message = null;

        // اضافه کردن آهنگ
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = SongModel::addSong($_POST, $_FILES);
            $message = $result;
        }

        $artists = ArtistModel::getAll();

        // صفحه‌بندی
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $songs = SongModel::getPaginated($limit, $offset);
        $totalSongs = SongModel::countAll();
        $totalPages = ceil($totalSongs / $limit);

        // ویو
        require '../app/View/songs/index.php';
    }

    
}
