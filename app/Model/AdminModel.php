<?php

namespace App\Model;

use Core\Model;

class AdminModel extends Model{
    protected static $table = "admin";

    public static function find_by_email($email)
    {
        if (!self::$db) {
            self::connect();
        }
        $query = self::$db->prepare("SELECT * FROM " . static::$table . " WHERE email=?");
        $query->execute([$email]);
        return $query->fetch();
    }
}