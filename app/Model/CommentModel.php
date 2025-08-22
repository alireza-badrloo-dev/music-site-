<?php
namespace App\Model;

use Core\Model;
use PDO;

class CommentModel extends Model
{
    protected static $table = "comment";

    // گرفتن همه نظرات همراه با عنوان آهنگ
    public static function getAllWithSong()
    {
        $db = self::connect();
        $query = $db->query("
            SELECT comment.*, song.title AS song_title
            FROM comment
            LEFT JOIN song ON comment.song_id = song.id
            ORDER BY comment.time DESC
        ");
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // گرفتن نظرات یک آهنگ خاص
    public static function getCommentsBySongId($song_id)
    {
        $db = self::connect();
        $query = $db->prepare("SELECT name, time, message FROM comment WHERE song_id=? ORDER BY time DESC");
        $query->execute([$song_id]);
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // حذف نظر با ID
    public static function deleteById($id)
    {
        $db = self::connect();
        $query = $db->prepare("DELETE FROM comment WHERE id = ?");
        return $query->execute([$id]);
    }

    // تعداد کل نظرات
    public static function countAll()
    {
        $db = self::connect();
        $query = $db->query("SELECT COUNT(*) as total FROM " . static::$table);
        $result = $query->fetch(PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }
}
