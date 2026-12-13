<?php

declare(strict_types=1);

namespace Tests;

use App\Core\Database;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use PDO;
use PHPUnit\Framework\TestCase;

final class ModelsIntegrationTest extends TestCase
{
    private Database $db;

    protected function setUp(): void
    {
        $pdo = new PDO('sqlite::memory:', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        ]);

        $pdo->exec('CREATE TABLE users (
            user_id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_name TEXT NOT NULL,
            user_email TEXT NOT NULL UNIQUE,
            user_password TEXT NOT NULL,
            user_image TEXT DEFAULT "default-avatar.png",
            user_bio TEXT DEFAULT NULL,
            user_twitter_link TEXT DEFAULT NULL,
            user_facebook_link TEXT DEFAULT NULL,
            user_youtube_link TEXT DEFAULT NULL,
            status INTEGER DEFAULT 1,
            user_role TEXT DEFAULT "subscriber",
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )');

        $pdo->exec('CREATE TABLE categorie (
            categorie_id INTEGER PRIMARY KEY AUTOINCREMENT,
            categorie_name TEXT NOT NULL,
            categorie_created_by INTEGER NOT NULL,
            categorie_created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )');

        $pdo->exec('CREATE TABLE post (
            post_id INTEGER PRIMARY KEY AUTOINCREMENT,
            post_title TEXT NOT NULL,
            post_author INTEGER NOT NULL,
            post_categorie INTEGER NOT NULL,
            post_tags TEXT DEFAULT NULL,
            post_header_image TEXT DEFAULT "default-post.jpg",
            post_body TEXT NOT NULL,
            post_status TEXT DEFAULT "published",
            post_views INTEGER DEFAULT 0,
            post_created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )');

        $this->db = new Database($pdo);
    }

    public function testUserRegisterLoginAndMissingUserSafety(): void
    {
        $users = new User($this->db);

        $this->assertFalse($users->login('missing@example.com', 'secret123'));

        $ok = $users->register([
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => password_hash('secret123', PASSWORD_DEFAULT),
        ]);
        $this->assertTrue($ok);
        $this->assertTrue($users->findUserByEmail('alice@example.com'));

        $logged = $users->login('alice@example.com', 'secret123');
        $this->assertIsObject($logged);
        $this->assertSame('Alice', $logged->user_name);
        $this->assertFalse($users->login('alice@example.com', 'wrongpass'));
    }

    public function testCategoryCrudAndPostSearchSqlInjectionSafety(): void
    {
        $users = new User($this->db);
        $users->register([
            'name' => 'Bob',
            'email' => 'bob@example.com',
            'password' => password_hash('secret123', PASSWORD_DEFAULT),
        ]);

        $categories = new Category($this->db);
        $this->assertTrue($categories->addCategorie(['categorie_name' => 'PHP 8', 'categorie_created_by' => 1]));
        $cat = $categories->getCategoriesByName('PHP 8');
        $this->assertIsObject($cat);

        $this->assertTrue($categories->updateCategorie(['categorie_id' => $cat->categorie_id, 'categorie_name' => 'Modern PHP']));
        $this->assertSame('Modern PHP', $categories->getCategoriesById((int) $cat->categorie_id)->categorie_name);

        $posts = new Post($this->db);
        $this->assertTrue($posts->AddPost([
            'post_title' => 'Strict Types in PHP 8.3',
            'post_author' => 1,
            'post_categorie' => (int) $cat->categorie_id,
            'post_tags' => 'php,security',
            'post_image' => 'default-post.jpg',
            'post_content' => '<p>Hello world</p>',
            'post_status' => 'published',
        ]));

        $found = $posts->searchPost('security');
        $this->assertCount(1, $found);

        // SQL injection attempt must safely return 0 rows
        $sqli = $posts->searchPost("' OR '1'='1");
        $this->assertCount(0, $sqli);
    }
}
