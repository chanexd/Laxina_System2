<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Priority
{
    public static function all(): array
    {
        $stmt = Database::getConnection()->query(
            'SELECT id, name FROM priorities ORDER BY id ASC'
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
