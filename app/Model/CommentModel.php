<?php
namespace App\Model;

use Core\Model;

class CommentModel extends Model
{
    protected static $table = "comment";

    public static function getCommentsBySongId($song_id)
    {
        $db = self::connect();
        $stmt = $db->prepare("SELECT name, time, message FROM comment WHERE song_id=? ORDER BY time DESC");
        $stmt->execute([$song_id]);
        return $stmt->fetchAll();
    }
}
?>
