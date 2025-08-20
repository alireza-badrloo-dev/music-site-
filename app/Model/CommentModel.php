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
        $stmt = $db->query("
            SELECT comment.*, song.title AS song_title
            FROM comment
            LEFT JOIN song ON comment.song_id = song.id
            ORDER BY comment.time DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // گرفتن نظرات یک آهنگ خاص
    public static function getCommentsBySongId($song_id)
    {
        $db = self::connect();
        $stmt = $db->prepare("SELECT name, time, message FROM comment WHERE song_id=? ORDER BY time DESC");
        $stmt->execute([$song_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // حذف نظر با ID
    public static function deleteById($id)
    {
        $db = self::connect();
        $stmt = $db->prepare("DELETE FROM comment WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // تعداد کل نظرات
    public static function countAll()
    {
        $db = self::connect();
        $stmt = $db->query("SELECT COUNT(*) as total FROM " . static::$table);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) $result['total'];
    }
}
