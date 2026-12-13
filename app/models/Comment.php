<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Comment
{
    private Database $db;

    public function __construct(?Database $db = null)
    {
        $this->db = $db ?? new Database();
    }

    public function getCommentCount(): int
    {
        $this->db->query('SELECT COUNT(*) AS total FROM comments');
        $row = $this->db->single();
        return (int) ($row ? $row->total : 0);
    }
}
