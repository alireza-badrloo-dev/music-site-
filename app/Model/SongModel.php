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
        $stmt = $db->prepare("
            SELECT s.id, s.nmusic AS song, s.image, a.name 
            FROM song s
            JOIN artist a ON s.artist_id = a.id
            WHERE s.is_featured = 1
            ORDER BY s.time DESC
            LIMIT :limit
        ");
        $stmt->bindValue(":limit", (int) $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function getSongsByArtist($artist_id)
    {
        $db = self::connect();
        $stmt = $db->prepare("
            SELECT s.id, s.title, s.summary, s.image, s.nsong, s.time
            FROM song s
            WHERE s.artist_id = ?
            ORDER BY s.time DESC
        ");
        $stmt->execute([$artist_id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // تعداد کل آهنگ‌ها
    public static function countAll()
    {
        $db = self::connect();
        $stmt = $db->query("SELECT COUNT(*) as total FROM " . static::$table);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }

    // گرفتن آهنگ‌ها با Pagination
    public static function getSongsByPage($page, $limit)
    {
        $db = self::connect();
        $offset = ($page - 1) * $limit;

        $stmt = $db->prepare("SELECT * FROM song ORDER BY time DESC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', (int) $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function getLatest($limit = 15)
    {
        $db = self::connect();
        $stmt = $db->prepare("SELECT id, title FROM " . static::$table . " ORDER BY time DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function find($id)
    {
        $db = self::connect();
        $stmt = $db->prepare("SELECT * FROM " . static::$table . " WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    // گرفتن آهنگ‌های یک خواننده با صفحه‌بندی
public static function countByArtist($artist_id)
{
    $db = self::connect();
    $stmt = $db->prepare("SELECT COUNT(*) FROM song WHERE artist_id = :artist_id");
    $stmt->bindValue(':artist_id', $artist_id, \PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchColumn();
}


public static function getByArtist($artist_id, $page = 1, $limit = 5)
{
    $offset = ($page - 1) * $limit;
    $db = self::connect();
    $stmt = $db->prepare("
        SELECT * FROM song 
        WHERE artist_id = :artist_id 
        ORDER BY time DESC 
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':artist_id', $artist_id, \PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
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

        // تعداد کل
        $stmtCount = $db->prepare("SELECT COUNT(*) FROM " . self::$table . $sqlWhere);
        $stmtCount->execute($params);
        $totalSongs = $stmtCount->fetchColumn();

        // نتایج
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


}
