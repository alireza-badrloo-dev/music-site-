<?php
namespace App\Model;

use Core\Model;
use PDO;

class SongModel extends Model
{
    protected static $table = "song";

    // گرفتن آهنگ‌های ویژه
    public static function getFeaturedSongs($limit = 8)
    {
        $db = self::connect();
        $query = $db->prepare("
            SELECT s.id, s.nmusic AS song, s.image, a.name 
            FROM song s
            JOIN artist a ON s.artist_id = a.id
            WHERE s.is_featured = 1
            ORDER BY s.time DESC
            LIMIT :limit
        ");
        $query->bindValue(":limit", (int) $limit, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function getSongsByArtist($artist_id)
    {
        $db = self::connect();
        $query = $db->prepare("
            SELECT s.id, s.title, s.summary, s.image, s.nsong, s.time
            FROM song s
            WHERE s.artist_id = ?
            ORDER BY s.time DESC
        ");
        $query->execute([$artist_id]);
        return $query->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function countAll()
    {
        $db = self::connect();
        return (int) $db->query("SELECT COUNT(*) FROM song")->fetchColumn();
    }

    public static function getSongs($limit, $offset)
    {
        $db = self::connect();
        $query = $db->prepare("SELECT s.*, a.name as artist_name FROM song s LEFT JOIN artist a ON s.artist_id = a.id ORDER BY s.time DESC LIMIT :limit OFFSET :offset");
        $query->bindValue(':limit', $limit, PDO::PARAM_INT);
        $query->bindValue(':offset', $offset, PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }




    // گرفتن آهنگ‌ها با Pagination
    public static function getSongsByPage($page, $limit)
    {
        $db = self::connect();
        $offset = ($page - 1) * $limit;

        $query = $db->prepare("SELECT * FROM song ORDER BY time DESC LIMIT :limit OFFSET :offset");
        $query->bindValue(':limit', (int) $limit, \PDO::PARAM_INT);
        $query->bindValue(':offset', (int) $offset, \PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function getSongsWithArtist($limit, $offset)
    {
        $db = self::connect();
        $query = $db->prepare("
        SELECT s.id, s.title, s.time, a.name AS artist_name
        FROM song s
        LEFT JOIN artist a ON s.artist_id = a.id
        ORDER BY s.id DESC
        LIMIT :limit OFFSET :offset
    ");
        $query->bindValue(':limit', $limit, PDO::PARAM_INT);
        $query->bindValue(':offset', $offset, PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getLatest($limit = 15)
    {
        $db = self::connect();
        $query = $db->prepare("SELECT id, title FROM " . static::$table . " ORDER BY time DESC LIMIT :limit");
        $query->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function find($id)
    {
        $db = self::connect();
        $query = $db->prepare("SELECT * FROM " . static::$table . " WHERE id = ?");
        $query->execute([$id]);
        return $query->fetch(\PDO::FETCH_ASSOC);
    }

    // گرفتن آهنگ‌های یک خواننده با صفحه‌بندی
    public static function countByArtist($artist_id)
    {
        $db = self::connect();
        $query = $db->prepare("SELECT COUNT(*) FROM song WHERE artist_id = :artist_id");
        $query->bindValue(':artist_id', $artist_id, \PDO::PARAM_INT);
        $query->execute();
        return $query->fetchColumn();
    }


    public static function getByArtist($artist_id, $page = 1, $limit = 5)
    {
        $offset = ($page - 1) * $limit;
        $db = self::connect();
        $query = $db->prepare("
        SELECT * FROM song 
        WHERE artist_id = :artist_id 
        ORDER BY time DESC 
        LIMIT :limit OFFSET :offset
    ");
        $query->bindValue(':artist_id', $artist_id, \PDO::PARAM_INT);
        $query->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $query->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll(\PDO::FETCH_ASSOC);
    }
    // گرفتن آهنگ‌ها با سرچ و صفحه‌بندی
    public static function search($query = '', $page = 1, $limit = 5)
    {
        $offset = ($page - 1) * $limit;
        $db = self::connect();

        $params = [];
        $sqlWhere = "";
        if ($query !== '') {
            $sqlWhere = " WHERE title LIKE :q OR artist_id IN (SELECT id FROM artist WHERE name LIKE :q) ";
            $params[':q'] = "%$query%";
        }

        
        $stmtCount = $db->prepare("SELECT COUNT(*) FROM " . self::$table . $sqlWhere);
        $stmtCount->execute($params);
        $totalSongs = $stmtCount->fetchColumn();

        
        $stmt = $db->prepare("SELECT * FROM " . self::$table . $sqlWhere . " ORDER BY time DESC LIMIT :limit OFFSET :offset");

        if ($query !== '') {
            $stmt->bindValue(':q', "%$query%", \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data' => $stmt->fetchAll(\PDO::FETCH_ASSOC),
            'total' => $totalSongs
        ];
    }

    public static function addSong($post, $files)
    {
        $artistId = (int) $post['artist_id'];
        $isFeatured = isset($post['is_featured']) ? (int) $post['is_featured'] : 0;
        $isMadahi = isset($post['madahi']) ? (int) $post['madahi'] : 0;
        $MusicName = (string) $post['nmusic'];

        $coverExt = strtolower(pathinfo($files['cover']['name'], PATHINFO_EXTENSION));
        $coverName = time() . "_cover." . $coverExt;

        $fileExt = strtolower(pathinfo($files['file']['name'], PATHINFO_EXTENSION));
        $fileName = time() . "_music." . $fileExt;

        if (!in_array($coverExt, ['png', 'jpg', 'jpeg'])) {
            return ['status' => 'error', 'message' => 'پسوند تصویر غیر مجاز است'];
        }
        if (!in_array($fileExt, ['mp3', 'wav', 'ogg'])) {
            return ['status' => 'error', 'message' => 'پسوند فایل صوتی غیر مجاز است'];
        }

        if (
            move_uploaded_file($files['cover']['tmp_name'], "../images/$coverName") &&
            move_uploaded_file($files['file']['tmp_name'], "../songs/$fileName")
        ) {
            return self::insert([
                'title' => $post['title'],
                'summary' => $post['summary'],
                'time' => time(),
                'image' => $coverName,
                'nsong' => $fileName,
                'artist_id' => $artistId,
                'is_featured' => $isFeatured,
                'nmusic' => $MusicName,
                'madahi' => $isMadahi
            ]) ? ['status' => 'success', 'message' => 'آهنگ با موفقیت آپلود شد']
                : ['status' => 'error', 'message' => 'خطا در ذخیره در پایگاه داده'];
        } else {
            return ['status' => 'error', 'message' => 'خطا در آپلود فایل‌ها'];
        }
    }
    public static function getPaginated($limit, $offset)
    {
        $db = self::connect();
        $query = $db->prepare("SELECT s.id, s.title, s.time, s.nsong, a.name AS artist_name
                              FROM song s
                              LEFT JOIN artist a ON s.artist_id = a.id
                              ORDER BY s.time DESC
                              LIMIT :limit OFFSET :offset");
        $query->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $query->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll();
    }

    public static function create(array $data)
    {
        $db = self::connect();
        $query = $db->prepare("INSERT INTO song (title, nmusic, artist_id, summary, image, nsong, is_featured, madahi, time)
                              VALUES (:title, :nmusic, :artist_id, :summary, :image, :nsong, :is_featured, :madahi, :time)");
        return $query->execute($data);
    }

    public static function updateSong($id, $post, $files, $oldSong)
{
    $db = self::connect();

    // مطمئن شدن که oldSong آرایه هست
    if (!is_array($oldSong)) {
        throw new \Exception("اطلاعات آهنگ قدیمی معتبر نیست");
    }

    $title = $post['title'] ?? '';
    $summary = $post['summary'] ?? '';
    $nmusic = $post['nmusic'] ?? '';
    $artist_id = $post['artist_id'] ?? '';
    $is_featured = isset($post['is_featured']) ? 1 : 0;
    $madahi = isset($post['madahi']) ? 1 : 0;

    $image = $oldSong['image'];
    $nsong = $oldSong['nsong'];

    if (!empty($files['cover']['name'])) {
        $ext = strtolower(pathinfo($files['cover']['name'], PATHINFO_EXTENSION));
        $image = time() . "_cover." . $ext;
        move_uploaded_file($files['cover']['tmp_name'], "images/" . $image);
    }

    if (!empty($files['file']['name'])) {
        $ext = strtolower(pathinfo($files['file']['name'], PATHINFO_EXTENSION));
        $nsong = time() . "_music." . $ext;
        move_uploaded_file($files['file']['tmp_name'], "songs/" . $nsong);
    }

    $query = $db->prepare("UPDATE song 
        SET title=?, summary=?, image=?, nsong=?, artist_id=?, is_featured=?, nmusic=?, madahi=? 
        WHERE id=?");

    return $query->execute([$title, $summary, $image, $nsong, $artist_id, $is_featured, $nmusic, $madahi, $id]);
}


    // گرفتن آهنگ بر اساس id
    public static function getSongById($id)
    {
        $db = self::connect();
        $query = $db->prepare("SELECT * FROM " . self::$table . " WHERE id = :id LIMIT 1");
        $query->bindValue(':id', (int) $id, \PDO::PARAM_INT);
        $query->execute();
        return $query->fetch(\PDO::FETCH_ASSOC);
    }



}
