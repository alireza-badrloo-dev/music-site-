<?php
namespace App\Model;

use Core\Model;
use PDO;

class ArtistModel extends Model
{
    protected static $table = "artist";

    // گرفتن همه خوانندگان
    public static function getAllArtists()
    {
        return self::select(['id', 'name']);
    }

    // گرفتن خواننده  ID
    public static function getArtistById($id)
    {
        return self::find($id);
    }

    // گرفتن آهنگ‌های یک خواننده با صفحه‌بندی
    public static function getSongsByArtist($artist_id, $page = 1, $limit = 5)
    {
        $offset = ($page - 1) * $limit;
        $db = self::connect();

        $query = $db->prepare("
            SELECT *
            FROM song
            WHERE artist_id = :artist_id
            ORDER BY time DESC
            LIMIT :limit OFFSET :offset
        ");
        $query->bindValue(':artist_id', $artist_id, PDO::PARAM_INT);
        $query->bindValue(':limit', $limit, PDO::PARAM_INT);
        $query->bindValue(':offset', $offset, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // گرفتن تعداد کل آهنگ‌های یک خواننده
    public static function countSongsByArtist($artist_id)
    {
        $db = self::connect();
        $query = $db->prepare("SELECT COUNT(*) FROM song WHERE artist_id = :artist_id");
        $query->bindValue(':artist_id', $artist_id, PDO::PARAM_INT);
        $query->execute();
        return (int) $query->fetchColumn();
    }

    // تعداد کل خوانندگان
    public static function countAll()
    {
        $db = self::connect();
        $query = $db->query("SELECT COUNT(*) as total FROM " . static::$table);
        $result = $query->fetch(PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }

    // گرفتن همه خوانندگان مرتب شده بر اساس شناسه
    public static function getAll()
    {
        $db = self::connect();
        return $db->query("SELECT id, name FROM artist ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    // افزودن خواننده جدید
    public static function add($name)
    {
        $db = self::connect();
        $query = $db->prepare("INSERT INTO artist (name) VALUES (?)");
        return $query->execute([$name]);
    }

    // حذف خواننده
    public static function delete($id)
    {
        $db = self::connect();
        $query = $db->prepare("DELETE FROM artist WHERE id = ?");
        return $query->execute([$id]);
    }
}
?>