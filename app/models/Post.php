<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Post
{
    private Database $db;

    public function __construct(?Database $db = null)
    {
        $this->db = $db ?? new Database();
    }

    public function changePostStatus(int $id, string $status): bool
    {
        $normalized = strtolower($status);
        if (!in_array($normalized, ['draft', 'published', 'archived'], true)) {
            return false;
        }

        $this->db->query('UPDATE post SET post_status = :status WHERE post_id = :id');
        $this->db->bind(':status', $normalized);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * @return list<object>
     */
    public function getPost(bool $onlyPublished = false): array
    {
        $where = $onlyPublished ? "WHERE post.post_status = 'published' " : '';
        $this->db->query(
            'SELECT post.*, users.user_name, users.user_id, categorie.categorie_name, '
            . 'post.post_id AS postId, post.post_created_at AS postCreated, users.created_at AS userCreated '
            . 'FROM post '
            . 'INNER JOIN users ON post.post_author = users.user_id '
            . 'INNER JOIN categorie ON post.post_categorie = categorie.categorie_id '
            . $where
            . 'ORDER BY post.post_created_at DESC'
        );
        return $this->db->resultSet();
    }

    public function getpostById(int $id): object|false
    {
        $this->db->query(
            'SELECT post.*, users.user_name, users.user_id, categorie.categorie_name, '
            . 'post.post_id AS postId, post.post_created_at AS postCreated, users.created_at AS userCreated '
            . 'FROM post '
            . 'INNER JOIN users ON post.post_author = users.user_id '
            . 'INNER JOIN categorie ON post.post_categorie = categorie.categorie_id '
            . 'WHERE post.post_id = :postId '
            . 'LIMIT 1'
        );
        $this->db->bind(':postId', $id);
        return $this->db->single();
    }

    /**
     * @return list<object>
     */
    public function searchPost(string $keyword): array
    {
        $term = '%' . trim($keyword) . '%';
        $this->db->query(
            'SELECT post.*, users.user_name, users.user_id, categorie.categorie_name, '
            . 'post.post_id AS postId, post.post_created_at AS postCreated, users.created_at AS userCreated '
            . 'FROM post '
            . 'INNER JOIN users ON post.post_author = users.user_id '
            . 'INNER JOIN categorie ON post.post_categorie = categorie.categorie_id '
            . "WHERE post.post_status = 'published' AND (post.post_tags LIKE :kw1 OR post.post_title LIKE :kw2) "
            . 'ORDER BY post.post_created_at DESC'
        );
        $this->db->bind(':kw1', $term);
        $this->db->bind(':kw2', $term);
        return $this->db->resultSet();
    }

    /**
     * @return list<object>
     */
    public function topLatestPost(int $limit = 3): array
    {
        $this->db->query(
            'SELECT post.*, users.user_name, categorie.categorie_name '
            . 'FROM post '
            . 'INNER JOIN users ON post.post_author = users.user_id '
            . 'INNER JOIN categorie ON post.post_categorie = categorie.categorie_id '
            . "WHERE post.post_status = 'published' "
            . 'ORDER BY post.post_created_at DESC LIMIT :limit'
        );
        $this->db->bind(':limit', $limit);
        return $this->db->resultSet();
    }

    public function postCount(): int
    {
        $this->db->query('SELECT COUNT(*) AS total FROM post');
        $row = $this->db->single();
        return (int) ($row ? $row->total : 0);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function AddPost(array $data): bool
    {
        $this->db->query(
            'INSERT INTO post (post_title, post_author, post_categorie, post_tags, post_header_image, post_body, post_status) '
            . 'VALUES (:title, :author, :categorie, :tags, :image, :body, :status)'
        );
        $this->db->bind(':title', (string) $data['post_title']);
        $this->db->bind(':author', (int) $data['post_author']);
        $this->db->bind(':categorie', (int) $data['post_categorie']);
        $this->db->bind(':tags', (string) $data['post_tags']);
        $this->db->bind(':image', (string) ($data['post_image'] ?? 'default-post.jpg'));
        $this->db->bind(':body', (string) $data['post_content']);
        $this->db->bind(':status', (string) ($data['post_status'] ?? 'published'));
        return $this->db->execute();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function EditPost(array $data): bool
    {
        $this->db->query(
            'UPDATE post SET post_title = :title, post_categorie = :categorie, '
            . 'post_tags = :tags, post_header_image = :image, post_body = :body WHERE post_id = :id'
        );
        $this->db->bind(':title', (string) $data['post_title']);
        $this->db->bind(':categorie', (int) $data['post_categorie']);
        $this->db->bind(':tags', (string) $data['post_tags']);
        $this->db->bind(':image', (string) $data['post_image']);
        $this->db->bind(':body', (string) $data['post_content']);
        $this->db->bind(':id', (int) $data['post_id']);
        return $this->db->execute();
    }

    public function DeletePost(int $id): bool
    {
        $this->db->query('DELETE FROM post WHERE post_id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * @return list<object>
     */
    public function getCategoriesPost(int $cateId): array
    {
        $this->db->query(
            'SELECT post.*, users.user_name, users.user_id, categorie.categorie_name, '
            . 'post.post_id AS postId, post.post_created_at AS postCreated, users.created_at AS userCreated '
            . 'FROM post '
            . 'INNER JOIN users ON post.post_author = users.user_id '
            . 'INNER JOIN categorie ON post.post_categorie = categorie.categorie_id '
            . "WHERE post.post_categorie = :categorie AND post.post_status = 'published' "
            . 'ORDER BY post.post_created_at DESC'
        );
        $this->db->bind(':categorie', $cateId);
        return $this->db->resultSet();
    }

    /**
     * @return list<object>
     */
    public function getAuthorPost(int $authId): array
    {
        $this->db->query(
            'SELECT post.*, users.user_name, users.user_id, categorie.categorie_name, '
            . 'post.post_id AS postId, post.post_created_at AS postCreated, users.created_at AS userCreated '
            . 'FROM post '
            . 'INNER JOIN users ON post.post_author = users.user_id '
            . 'INNER JOIN categorie ON post.post_categorie = categorie.categorie_id '
            . "WHERE post.post_author = :authorId AND post.post_status = 'published' "
            . 'ORDER BY post.post_created_at DESC'
        );
        $this->db->bind(':authorId', $authId);
        return $this->db->resultSet();
    }
}
