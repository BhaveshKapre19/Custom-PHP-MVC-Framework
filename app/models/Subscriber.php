<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Subscriber
{
    private Database $db;

    public function __construct(?Database $db = null)
    {
        $this->db = $db ?? new Database();
    }

    public function SubCount(): int
    {
        $this->db->query('SELECT COUNT(*) AS total FROM subscribers');
        $row = $this->db->single();
        return (int) ($row ? $row->total : 0);
    }
}
