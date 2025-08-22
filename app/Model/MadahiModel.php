<?php
namespace App\Model;

use Core\Model;

class MadahiModel extends Model
{
    protected static $table = "song";

    public static function getMadahi($page = 1, $limit = 5)
    {
        $offset = ($page - 1) * $limit;
        $db = self::connect();

        $query = $db->prepare("
            SELECT s.id, s.title, s.summary, s.image, s.nsong, s.time, a.name AS artist
            FROM song s
            JOIN artist a ON s.artist_id = a.id
            WHERE s.madahi = 1
            ORDER BY s.time DESC
            LIMIT :limit OFFSET :offset
        ");
        $query->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $query->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function countMadahi()
    {
        $db = self::connect();
        return $db->query("SELECT COUNT(*) FROM song WHERE madahi = 1")->fetchColumn();
    }
}
?>
