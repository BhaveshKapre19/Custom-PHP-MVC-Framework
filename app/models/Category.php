<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Category
{
    private Database $db;

    public function __construct(?Database $db = null)
    {
        $this->db = $db ?? new Database();
    }

    /**
     * @return list<object>
     */
    public function getCategories(): array
    {
        $this->db->query('SELECT * FROM categorie ORDER BY categorie_name ASC');
        return $this->db->resultSet();
    }

    public function getCategoriesById(int $id): object|false
    {
        $this->db->query('SELECT * FROM categorie WHERE categorie_id = :id LIMIT 1');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getCategoriesByName(string $name): object|false
    {
        $this->db->query('SELECT * FROM categorie WHERE categorie_name = :name LIMIT 1');
        $this->db->bind(':name', $name);
        return $this->db->single();
    }

    public function CateCount(): int
    {
        $this->db->query('SELECT COUNT(*) AS total FROM categorie');
        $row = $this->db->single();
        return (int) ($row ? $row->total : 0);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function addCategorie(array $data): bool
    {
        $this->db->query(
            'INSERT INTO categorie (categorie_name, categorie_created_by) VALUES (:catName, :catCreBy)'
        );
        $this->db->bind(':catName', (string) $data['categorie_name']);
        $this->db->bind(':catCreBy', (int) $data['categorie_created_by']);
        return $this->db->execute();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function updateCategorie(array $data): bool
    {
        $this->db->query('UPDATE categorie SET categorie_name = :cateName WHERE categorie_id = :id');
        $this->db->bind(':cateName', (string) $data['categorie_name']);
        $this->db->bind(':id', (int) $data['categorie_id']);
        return $this->db->execute();
    }

    public function deleteCategorie(int $id): bool
    {
        $this->db->query('DELETE FROM categorie WHERE categorie_id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
