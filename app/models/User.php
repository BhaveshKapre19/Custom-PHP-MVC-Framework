<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class User
{
    private Database $db;

    public function __construct(?Database $db = null)
    {
        $this->db = $db ?? new Database();
    }

    public function DelUser(int $id): bool
    {
        $this->db->query('DELETE FROM users WHERE user_id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function register(array $data): bool
    {
        $this->db->query(
            'INSERT INTO users (user_name, user_email, user_password) VALUES (:name, :email, :password)'
        );
        $this->db->bind(':name', (string) $data['name']);
        $this->db->bind(':email', (string) $data['email']);
        $this->db->bind(':password', (string) $data['password']);
        return $this->db->execute();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function editUser(array $data): bool
    {
        $this->db->query(
            'UPDATE users SET user_name = :name, user_email = :email, '
            . 'user_twitter_link = :twLink, user_facebook_link = :fbLink, '
            . 'user_youtube_link = :ytLink, user_bio = :bio, user_image = :Image '
            . 'WHERE user_id = :userId'
        );
        $this->db->bind(':name', (string) $data['userName']);
        $this->db->bind(':email', (string) $data['userEmail']);
        $this->db->bind(':twLink', (string) ($data['usertwlink'] ?? ''));
        $this->db->bind(':fbLink', (string) ($data['userfblink'] ?? ''));
        $this->db->bind(':ytLink', (string) ($data['userYtlink'] ?? ''));
        $this->db->bind(':bio', (string) ($data['userBio'] ?? ''));
        $this->db->bind(':Image', (string) ($data['userImage'] ?? 'default-avatar.png'));
        $this->db->bind(':userId', (int) $data['userID']);
        return $this->db->execute();
    }

    public function login(string $email, string $password): object|false
    {
        $this->db->query('SELECT * FROM users WHERE user_email = :email LIMIT 1');
        $this->db->bind(':email', $email);

        $row = $this->db->single();
        if ($row === false || empty($row->user_password)) {
            return false;
        }

        if (password_verify($password, (string) $row->user_password)) {
            return $row;
        }

        return false;
    }

    public function findUserByEmail(string $email): bool
    {
        $this->db->query('SELECT user_id FROM users WHERE user_email = :email LIMIT 1');
        $this->db->bind(':email', $email);
        return $this->db->single() !== false;
    }

    public function findUserByName(string $name): object|false
    {
        $this->db->query('SELECT * FROM users WHERE user_name = :name LIMIT 1');
        $this->db->bind(':name', $name);
        return $this->db->single();
    }

    public function findUserById(int $id): object|false
    {
        $this->db->query(
            'SELECT user_id, user_name, user_email, user_image, user_bio, '
            . 'user_twitter_link, user_facebook_link, user_youtube_link, status, user_role, created_at '
            . 'FROM users WHERE user_id = :Id LIMIT 1'
        );
        $this->db->bind(':Id', $id);
        return $this->db->single();
    }

    public function userEmailData(string $email): object|false
    {
        $this->db->query(
            'SELECT user_id, user_name, user_email, user_image, user_bio, '
            . 'user_twitter_link, user_facebook_link, user_youtube_link, status, user_role, created_at '
            . 'FROM users WHERE user_email = :email LIMIT 1'
        );
        $this->db->bind(':email', $email);
        return $this->db->single();
    }

    /**
     * @return list<object>
     */
    public function showAllUsers(): array
    {
        $this->db->query(
            'SELECT user_id, user_name, user_email, user_image, user_bio, '
            . 'user_twitter_link, user_facebook_link, user_youtube_link, status, user_role, created_at '
            . 'FROM users ORDER BY user_id ASC'
        );
        return $this->db->resultSet();
    }

    public function userCount(): int
    {
        $this->db->query('SELECT COUNT(*) AS total FROM users');
        $row = $this->db->single();
        return (int) ($row ? $row->total : 0);
    }

    public function UserActOrInc(int $id, int $status): bool
    {
        $this->db->query('UPDATE users SET status = :status WHERE user_id = :id');
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
