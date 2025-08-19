<?php
namespace App\Model;

use Core\Model;

class FeaturedModel extends Model
{
    protected static $table = "song";

    public static function getFeatured($page = 1, $limit = 5)
    {
        $offset = ($page - 1) * $limit;
        $db = self::connect();

        $stmt = $db->prepare("
            SELECT s.id, s.title, s.summary, s.image, s.nsong, s.time, a.name AS artist
            FROM song s
            JOIN artist a ON s.artist_id = a.id
            WHERE s.is_featured = 1
            ORDER BY s.time DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function countFeatured()
    {
        $db = self::connect();
        return $db->query("SELECT COUNT(*) FROM song WHERE is_featured = 1")->fetchColumn();
    }
}
?>