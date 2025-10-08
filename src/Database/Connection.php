<?php

namespace App\Database;

use \PDO;

class Connection
{
    public static function getPDO(): PDO
    {
        return  new PDO('mysql:host=localhost;dbname=tutoblog', 'root', '3059', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::MYSQL_ATTR_FOUND_ROWS => true,
        ]);
    }
}
