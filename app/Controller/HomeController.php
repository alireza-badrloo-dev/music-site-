<?php
namespace App\Controller;

use App\Model\ArtistModel;
use App\Model\CommentModel;
use App\Model\FeaturedModel;
use App\Model\MadahiModel;
use App\Model\SongModel;
use Core\Controller;

class HomeController extends Controller
{




    public function index()
    {


        $song = SongModel::select(["id", "title", "summary", "time", "nsong", "image"]);
        $limit = 5;
        $currentPage = isset($_GET['page']) ? (int) $_GET['page'] : 1;

        $songs = SongModel::getSongsByPage($currentPage, $limit);

        $totalSongs = SongModel::countAll();
        $totalPages = ceil($totalSongs / $limit);

        return view("Home", compact("songs", "currentPage", "totalPages"));




    }

    public function music($id)
    {
        $songModel = new SongModel();
        $commentModel = new CommentModel();

        $song = $songModel->find($id);
        $comments = $commentModel::getCommentsBySongId($id);

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {
            if (!empty($_POST["name"]) && !empty($_POST["email"]) && !empty($_POST["comment"])) {

                header("Location: /music/$id"); // جلوگیری از رفرش دوباره فرم
                exit;
            }
        }

        view("Music", ["song" => $song, "comments" => $comments, "id" => $id ]);
    }

    public function addComment()
    {
        if (
            isset($_POST["name"], $_POST["email"], $_POST["message"], $_POST["song_id"]) &&
            !empty($_POST["name"]) && !empty($_POST["email"]) && !empty($_POST["message"])
        ) {

            $data = [
                "name" => $_POST["name"],
                "email" => $_POST["email"],
                "message" => $_POST["message"],
                "song_id" => $_POST["song_id"],
                "time" => time()
            ];

            if (CommentModel::insert($data)) {
                $_SESSION["success"] = "نظر شما با موفقیت ثبت شد";
            } else {
                $_SESSION["fail"] = "خطا در ثبت نظر";
            }
        } else {
            $_SESSION["fail"] = "تکمیل کردن کلیه موارد الزامی است";
        }

        // ریدایرکت به صفحه آهنگ
        $song_id = $_POST["song_id"] ?? 0;
        redirect("/music/" . $song_id);
    }

    public function featured($page = 1)
    {
        $limit = 5;
        $songs = FeaturedModel::getFeatured($page, $limit);
        $total = FeaturedModel::countFeatured();
        $totalPages = ceil($total / $limit);

        view("Featured", [
            "songs" => $songs,
            "page" => $page,
            "totalPages" => $totalPages
        ]);
    }
    public function artist($id)
    {
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $limit = 5;

        $artist = ArtistModel::getArtistById($id);
        if (!$artist) {
            die("خواننده پیدا نشد");
        }

        $totalRows = SongModel::countByArtist($id);
        $totalPages = ceil($totalRows / $limit);

        $songs = SongModel::getByArtist($id, $page, $limit);

        view('ArtistSongs', [
            'artist' => $artist,
            'songs' => $songs,
            'page' => $page,
            'artist_id' => $id,
            'totalPages' => $totalPages
        ]);
    }


    public function madahi($page = 1)
    {
        $limit = 5;
        $songs = MadahiModel::getMadahi($page, $limit);
        $total = MadahiModel::countMadahi();
        $totalPages = ceil($total / $limit);

        view("Madahi", [
            "songs" => $songs,
            "page" => $page,
            "totalPages" => $totalPages
        ]);
    }

    public function search()
    {
        $query = $_GET['q'] ?? '';
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $limit = 5;

        $result = SongModel::search($query, $page, $limit);

        $data = $result['data'];
        $totalSongs = $result['total'];
        $totalPages = ceil($totalSongs / $limit);
        $currentPage = $page;

        view('SearchResults', compact('data', 'query', 'currentPage', 'totalPages'));
    }



}




?>