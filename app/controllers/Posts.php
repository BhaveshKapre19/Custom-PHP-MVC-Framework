<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;

class Posts extends Controller
{
    private Post $postModel;
    private User $userModel;
    private Category $cateModel;

    public function __construct()
    {
        $this->postModel = new Post();
        $this->userModel = new User();
        $this->cateModel = new Category();
    }

    public function index(): void
    {
        $data = [
            'title' => 'Posts',
            'banner_Header_Text' => 'Articles',
            'banner_Sub_Text' => 'Explore all technical posts',
            'post' => $this->postModel->getPost(true),
            'user' => $this->userModel->showAllUsers(),
            'categorie' => $this->cateModel->getCategories(),
        ];

        $this->view('posts', $data);
    }

    public function viewPost(string $postId): void
    {
        $id = filter_var($postId, FILTER_VALIDATE_INT);
        $postById = $id !== false ? $this->postModel->getpostById($id) : false;

        if ($postById === false || $postById->post_status !== 'published') {
            $this->abort(404, 'Post not found.');
        }

        $data = [
            'title' => $postById->post_title,
            'banner_Header_Text' => $postById->post_title,
            'banner_Sub_Text' => 'By ' . $postById->user_name,
            'postData' => $postById,
            'categorie' => $this->cateModel->getCategories(),
            'user' => $this->userModel->showAllUsers(),
        ];

        $this->view('post', $data);
    }

    public function Search(): void
    {
        $keyword = trim((string) ($_GET['search'] ?? ''));

        $data = [
            'banner_Header_Text' => 'Search',
            'banner_Sub_Text' => $keyword !== '' ? 'Results for "' . $keyword . '"' : 'Search articles',
            'title' => 'Search',
            'searchData' => $keyword !== '' ? $this->postModel->searchPost($keyword) : [],
            'categorie' => $this->cateModel->getCategories(),
            'user' => $this->userModel->showAllUsers(),
            'searchKeyword' => $keyword,
        ];

        $this->view('search', $data);
    }

    public function Categorie(string $catName): void
    {
        $decodedName = urldecode($catName);
        $cate = $this->cateModel->getCategoriesByName($decodedName);
        if ($cate === false) {
            $this->abort(404, 'Category not found.');
        }

        $data = [
            'title' => $cate->categorie_name,
            'banner_Sub_Text' => 'Category',
            'banner_Header_Text' => $cate->categorie_name,
            'catePostData' => $this->postModel->getCategoriesPost((int) $cate->categorie_id),
            'user' => $this->userModel->showAllUsers(),
            'categorie' => $this->cateModel->getCategories(),
        ];

        $this->view('categorie', $data);
    }

    public function Author(string $authId): void
    {
        $id = filter_var($authId, FILTER_VALIDATE_INT);
        $author = $id !== false ? $this->userModel->findUserById($id) : false;
        if ($author === false) {
            $this->abort(404, 'Author not found.');
        }

        $data = [
            'title' => $author->user_name,
            'banner_Sub_Text' => 'Articles by author',
            'banner_Header_Text' => $author->user_name,
            'AuthPostData' => $this->postModel->getAuthorPost((int) $author->user_id),
            'user' => $this->userModel->showAllUsers(),
            'categorie' => $this->cateModel->getCategories(),
        ];

        $this->view('Author', $data);
    }
}
