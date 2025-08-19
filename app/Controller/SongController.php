<?php


namespace App\Controller;

use App\Model\SongModel;

class SongController
{
    public function index()
    {
        $query = isset($_GET['q']) ? trim($_GET['q']) : '';
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
        if ($page < 1) $page = 1;

        $limit = 5;
        $result = SongModel::search($query, $page, $limit);

        $data = $result['data'];
        $totalSongs = $result['total'];
        $totalPages = ceil($totalSongs / $limit);

        view('songs/index', [
            'data' => $data,
            'query' => $query,
            'page' => $page,
            'totalPages' => $totalPages
        ]);
    }
}
?>