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

    // گرفتن خواننده با ID
    public static function getArtistById($id)
    {
        return self::find($id);
    }

    // گرفتن آهنگ‌های یک خواننده با صفحه‌بندی
    public static function getSongsByArtist($artist_id, $page = 1, $limit = 5)
    {
        $offset = ($page - 1) * $limit;
        $db = self::connect();

        $stmt = $db->prepare("
            SELECT *
            FROM song
            WHERE artist_id = :artist_id
            ORDER BY time DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':artist_id', $artist_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // گرفتن تعداد کل آهنگ‌های یک خواننده برای محاسبه totalPages
    public static function countSongsByArtist($artist_id)
    {
        $db = self::connect();
        $stmt = $db->prepare("SELECT COUNT(*) FROM song WHERE artist_id = :artist_id");
        $stmt->bindValue(':artist_id', $artist_id, PDO::PARAM_INT);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

   

   
}
?>