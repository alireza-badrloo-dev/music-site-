<?php
// Core/Model.php
namespace Core;

use PDO;
use PDOException;

class Model
{
    protected static $table;
    protected static $db;

    // اتصال به دیتابیس و بازگرداندن PDO
    protected static function connect()
    {
        if (!self::$db) {
            try {
                self::$db = new PDO("mysql:host=localhost;dbname=music;charset=utf8", "root", "");
            } catch (PDOException $e) {
                die("خطا در اتصال به دیتابیس: " . $e->getMessage());
            }
        }
        return self::$db;
    }

    public static function select($columns = [])
    {
        $db = self::connect();
        if ($columns) {
            $query = $db->query("SELECT " . implode(", ", $columns) . " FROM " . static::$table);
        } else {
            $query = $db->query("SELECT * FROM " . static::$table);
        }
        return $query->fetchAll();
    }

    public static function find($id)
    {
        if (!self::$db) {
            self::connect();
        }
        $query = self::$db->prepare("SELECT * FROM " . static::$table . " WHERE id=?");
        $query->execute([$id]);
        return $query->fetch();
    }

    public static function insert($data)
    {
        if (!self::$db) {
            self::connect();
        }
        $placeholders = array_fill(0, count($data), "?");
        $query = self::$db->prepare("INSERT INTO " . static::$table . " (" . implode(", ", array_keys($data)) . ") VALUES(" . implode(", ", $placeholders) . ")");
        return $query->execute(array_values($data));
    }

    public static function update($id, $data)
    {
        if (!self::$db) {
            self::connect();
        }
        
        foreach ($data as $key => $value) {
            $columns[] = "$key=?";
        }
        $query = self::$db->prepare("UPDATE " . static::$table . " SET " . implode(", ", $columns) . " WHERE id=?");
        $values = array_values($data);
        $values[] = $id;
        return $query->execute($values);
    }

    public static function delete($id)
    {
        if (!self::$db) {
            self::connect();
        }
        $query = self::$db->prepare("DELETE FROM " . static::$table . " WHERE id=?");
        return $query->execute([$id]);
    }



}
