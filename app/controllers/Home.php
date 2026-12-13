<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;

class Home extends Controller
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
            'title' => 'Home',
            'banner_Header_Text' => SITENAME,
            'banner_Sub_Text' => 'My Technical Blog',
            'post' => $this->postModel->topLatestPost(),
            'user' => $this->userModel->showAllUsers(),
            'categorie' => $this->cateModel->getCategories(),
            'getReq' => isset($_GET['Cid']) ? (string) $_GET['Cid'] : null,
        ];

        $this->view('index', $data);
    }

    public function aboutUs(): void
    {
        $data = [
            'title' => 'About Us',
            'banner_Header_Text' => SITENAME,
            'banner_Sub_Text' => 'About Us',
            'post' => $this->postModel->topLatestPost(),
            'user' => $this->userModel->showAllUsers(),
            'categorie' => $this->cateModel->getCategories(),
        ];

        $this->view('about_Us', $data);
    }
}
