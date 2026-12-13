<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\FileUploader;
use App\Models\Category;
use App\Models\Post;
use App\Models\Subscriber;
use App\Models\User;
use RuntimeException;

class Admin extends Controller
{
    private Post $postModel;
    private User $userModel;
    private Category $cateModel;
    private Subscriber $subModel;

    public function __construct()
    {
        $this->requireRole('admin', 'author');
        $this->postModel = new Post();
        $this->userModel = new User();
        $this->cateModel = new Category();
        $this->subModel = new Subscriber();
    }

    public function index(): void
    {
        $data = [
            'actClass' => 'Home',
            'subCount' => $this->subModel->SubCount(),
            'postCount' => $this->postModel->postCount(),
            'cateCount' => $this->cateModel->CateCount(),
            'post_data' => $this->postModel->getPost(false),
            'userCount' => $this->userModel->userCount(),
            'cateData' => $this->cateModel->getCategories(),
            'usersData' => $this->userModel->showAllUsers(),
        ];

        $this->view('Admin/index', $data);
    }

    public function PublishPost(string $id): void
    {
        $this->requirePostWithCsrf();
        $postId = (int) $id;
        $post = $this->postModel->getpostById($postId);
        if ($post === false) {
            $this->abort(404, 'Post not found.');
        }

        $this->ensurePostAccess($post);
        $this->postModel->changePostStatus($postId, 'published');
        flash('admin_msg', 'Post published.');
        redirect('Admin');
    }

    public function DraftPost(string $id): void
    {
        $this->requirePostWithCsrf();
        $postId = (int) $id;
        $post = $this->postModel->getpostById($postId);
        if ($post === false) {
            $this->abort(404, 'Post not found.');
        }

        $this->ensurePostAccess($post);
        $this->postModel->changePostStatus($postId, 'draft');
        flash('admin_msg', 'Post moved to draft.');
        redirect('Admin');
    }

    public function addPost(): void
    {
        $categories = $this->cateModel->getCategories();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $this->requirePostWithCsrf();

            $data = [
                'actClass' => 'Home',
                'categories' => $categories,
                'post_categorie' => (string) ($_POST['post_categorie'] ?? ''),
                'post_title' => trim((string) ($_POST['post_title'] ?? '')),
                'post_content' => trim((string) ($_POST['post_content'] ?? '')),
                'post_tags' => trim((string) ($_POST['post_tags'] ?? '')),
                'post_author' => (int) $_SESSION['user_id'],
                'post_title_error' => '',
                'post_categorie_error' => '',
                'post_tags_error' => '',
                'post_content_error' => '',
                'post_image_error' => '',
            ];

            if ($data['post_title'] === '') {
                $data['post_title_error'] = 'Please enter the title.';
            }
            if ($data['post_categorie'] === '' || filter_var($data['post_categorie'], FILTER_VALIDATE_INT) === false) {
                $data['post_categorie_error'] = 'Please select a valid category.';
            }
            if ($data['post_content'] === '') {
                $data['post_content_error'] = 'Please enter the content.';
            }
            if ($data['post_tags'] === '') {
                $data['post_tags_error'] = 'Please enter tags.';
            }

            $uploadedImage = 'default-post.jpg';
            if (isset($_FILES['postHeaderImg'])) {
                try {
                    $uploaded = FileUploader::uploadImage($_FILES['postHeaderImg'], APPROOT . '/public/postImages');
                    if ($uploaded !== null) {
                        $uploadedImage = $uploaded;
                    }
                } catch (RuntimeException $e) {
                    $data['post_image_error'] = $e->getMessage();
                }
            }

            if (
                $data['post_title_error'] === '' &&
                $data['post_categorie_error'] === '' &&
                $data['post_content_error'] === '' &&
                $data['post_tags_error'] === '' &&
                $data['post_image_error'] === ''
            ) {
                $data['post_image'] = $uploadedImage;
                if ($this->postModel->AddPost($data)) {
                    flash('admin_msg', 'Post created successfully.');
                    redirect('Admin');
                }
                flash('admin_msg', 'Unable to save post.', 'alert alert-danger');
            }

            $this->view('Admin/addPost', $data);
            return;
        }

        $this->view('Admin/addPost', [
            'actClass' => 'Home',
            'categories' => $categories,
            'post_categorie' => '',
            'post_title' => '',
            'post_content' => '',
            'post_tags' => '',
            'post_title_error' => '',
            'post_categorie_error' => '',
            'post_tags_error' => '',
            'post_content_error' => '',
            'post_image_error' => '',
        ]);
    }

    public function editPost(string $id): void
    {
        $postId = (int) $id;
        $editPost = $this->postModel->getpostById($postId);
        if ($editPost === false) {
            $this->abort(404, 'Post not found.');
        }

        $this->ensurePostAccess($editPost);
        $categories = $this->cateModel->getCategories();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $this->requirePostWithCsrf();

            $data = [
                'post_id' => $postId,
                'categories' => $categories,
                'post_categorie' => (string) ($_POST['post_categorie'] ?? ''),
                'post_title' => trim((string) ($_POST['post_title'] ?? '')),
                'post_content' => trim((string) ($_POST['post_content'] ?? '')),
                'post_tags' => trim((string) ($_POST['post_tags'] ?? '')),
                'post_image' => $editPost->post_header_image,
                'post_title_error' => '',
                'post_categorie_error' => '',
                'post_tags_error' => '',
                'post_content_error' => '',
                'post_image_error' => '',
            ];

            if ($data['post_title'] === '') {
                $data['post_title_error'] = 'Please enter the title.';
            }
            if ($data['post_categorie'] === '' || filter_var($data['post_categorie'], FILTER_VALIDATE_INT) === false) {
                $data['post_categorie_error'] = 'Please select a valid category.';
            }
            if ($data['post_content'] === '') {
                $data['post_content_error'] = 'Please enter the content.';
            }
            if ($data['post_tags'] === '') {
                $data['post_tags_error'] = 'Please enter tags.';
            }

            if (isset($_FILES['postHeaderImg'])) {
                try {
                    $uploaded = FileUploader::uploadImage($_FILES['postHeaderImg'], APPROOT . '/public/postImages');
                    if ($uploaded !== null) {
                        $data['post_image'] = $uploaded;
                    }
                } catch (RuntimeException $e) {
                    $data['post_image_error'] = $e->getMessage();
                }
            }

            if (
                $data['post_title_error'] === '' &&
                $data['post_categorie_error'] === '' &&
                $data['post_content_error'] === '' &&
                $data['post_tags_error'] === '' &&
                $data['post_image_error'] === ''
            ) {
                if ($this->postModel->EditPost($data)) {
                    flash('admin_msg', 'Post updated successfully.');
                    redirect('Admin');
                }
                flash('admin_msg', 'Unable to update post.', 'alert alert-danger');
            }

            $this->view('Admin/editPost', $data);
            return;
        }

        $this->view('Admin/editPost', [
            'post_id' => $postId,
            'categories' => $categories,
            'post_categorie' => (string) $editPost->post_categorie,
            'post_title' => $editPost->post_title,
            'post_content' => $editPost->post_body,
            'post_tags' => $editPost->post_tags,
            'post_image' => $editPost->post_header_image,
            'post_title_error' => '',
            'post_categorie_error' => '',
            'post_tags_error' => '',
            'post_content_error' => '',
            'post_image_error' => '',
        ]);
    }

    public function DeletePost(string $id): void
    {
        $this->requirePostWithCsrf();
        $postId = (int) $id;
        $post = $this->postModel->getpostById($postId);
        if ($post === false) {
            $this->abort(404, 'Post not found.');
        }

        $this->ensurePostAccess($post);
        $this->postModel->DeletePost($postId);
        flash('admin_msg', 'Post deleted.');
        redirect('Admin');
    }

    public function AddCategorie(): void
    {
        $this->requirePostWithCsrf();
        $name = trim((string) ($_POST['categorie_name'] ?? ''));

        if ($name === '') {
            flash('admin_msg', 'Category name cannot be empty.', 'alert alert-danger');
            redirect('Admin');
        }

        $this->cateModel->addCategorie([
            'categorie_name' => $name,
            'categorie_created_by' => (int) $_SESSION['user_id'],
        ]);
        flash('admin_msg', 'Category added.');
        redirect('Admin');
    }

    public function updateCategorie(string $id): void
    {
        $cateId = (int) $id;
        $cate = $this->cateModel->getCategoriesById($cateId);
        if ($cate === false) {
            $this->abort(404, 'Category not found.');
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $this->requirePostWithCsrf();
            $name = trim((string) ($_POST['categorie_name'] ?? ''));
            if ($name === '') {
                $this->view('Admin/updateCategorie', [
                    'categorie_id' => $cateId,
                    'catename' => $name,
                    'cate_error' => 'Please enter a category name.',
                ]);
                return;
            }

            $this->cateModel->updateCategorie([
                'categorie_id' => $cateId,
                'categorie_name' => $name,
            ]);
            flash('admin_msg', 'Category updated.');
            redirect('Admin');
        }

        $this->view('Admin/updateCategorie', [
            'categorie_id' => $cateId,
            'catename' => $cate->categorie_name,
            'cate_error' => '',
        ]);
    }

    public function DeleteCategorie(string $id): void
    {
        $this->requirePostWithCsrf();
        $this->cateModel->deleteCategorie((int) $id);
        flash('admin_msg', 'Category deleted.');
        redirect('Admin');
    }

    public function ActiveUser(string $id): void
    {
        $this->requireRole('admin');
        $this->requirePostWithCsrf();
        $this->userModel->UserActOrInc((int) $id, 1);
        flash('admin_msg', 'User activated.');
        redirect('Admin');
    }

    public function InActiveUser(string $id): void
    {
        $this->requireRole('admin');
        $this->requirePostWithCsrf();
        $targetId = (int) $id;
        if ($targetId === (int) $_SESSION['user_id']) {
            flash('admin_msg', 'You cannot deactivate your own account.', 'alert alert-warning');
            redirect('Admin');
        }
        $this->userModel->UserActOrInc($targetId, 0);
        flash('admin_msg', 'User deactivated.');
        redirect('Admin');
    }

    public function DeleteUser(string $id): void
    {
        $this->requireRole('admin');
        $this->requirePostWithCsrf();
        $targetId = (int) $id;
        if ($targetId === (int) $_SESSION['user_id']) {
            flash('admin_msg', 'You cannot delete your own account.', 'alert alert-warning');
            redirect('Admin');
        }
        $this->userModel->DelUser($targetId);
        flash('admin_msg', 'User deleted.');
        redirect('Admin');
    }

    public function Profile(): void
    {
        $userData = $this->userModel->findUserById((int) $_SESSION['user_id']);
        if ($userData === false) {
            $this->abort(404, 'User not found.');
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $this->requirePostWithCsrf();

            $data = [
                'actClass' => 'Profile',
                'userName' => trim((string) ($_POST['name'] ?? '')),
                'userEmail' => trim((string) ($_POST['email'] ?? '')),
                'userfblink' => trim((string) ($_POST['fbLink'] ?? '')),
                'usertwlink' => trim((string) ($_POST['twiterlink'] ?? '')),
                'userYtlink' => trim((string) ($_POST['ytLink'] ?? '')),
                'userBio' => trim((string) ($_POST['bio'] ?? '')),
                'userImage' => (string) $userData->user_image,
                'name_error' => '',
                'email_error' => '',
                'image_error' => '',
            ];

            if ($data['userName'] === '') {
                $data['name_error'] = 'Please enter your name.';
            }
            if ($data['userEmail'] === '' || filter_var($data['userEmail'], FILTER_VALIDATE_EMAIL) === false) {
                $data['email_error'] = 'Please enter a valid email.';
            }

            if (isset($_FILES['profImg'])) {
                $uploadDir = APPROOT . '/public/userImages/' . $data['userName'] . '_' . $userData->user_id;
                try {
                    $uploaded = FileUploader::uploadImage($_FILES['profImg'], $uploadDir);
                    if ($uploaded !== null) {
                        $data['userImage'] = $uploaded;
                    }
                } catch (RuntimeException $e) {
                    $data['image_error'] = $e->getMessage();
                }
            }

            if ($data['name_error'] === '' && $data['email_error'] === '' && $data['image_error'] === '') {
                $data['userID'] = (int) $userData->user_id;
                if ($this->userModel->editUser($data)) {
                    $_SESSION['user_name'] = $data['userName'];
                    $_SESSION['user_email'] = $data['userEmail'];
                    $_SESSION['user_image'] = $data['userImage'];
                    flash('admin_msg', 'Profile updated.');
                    redirect('Admin/Profile');
                }
                flash('admin_msg', 'Unable to update profile.', 'alert alert-danger');
            }

            $this->view('Admin/profile', $data);
            return;
        }

        $this->view('Admin/profile', [
            'actClass' => 'Profile',
            'userName' => $userData->user_name,
            'userEmail' => $userData->user_email,
            'userfblink' => (string) ($userData->user_facebook_link ?? ''),
            'usertwlink' => (string) ($userData->user_twitter_link ?? ''),
            'userYtlink' => (string) ($userData->user_youtube_link ?? ''),
            'userBio' => (string) ($userData->user_bio ?? ''),
            'userImage' => (string) ($userData->user_image ?? 'default-avatar.png'),
            'name_error' => '',
            'email_error' => '',
            'image_error' => '',
        ]);
    }

    private function ensurePostAccess(object $post): void
    {
        $isAdmin = strtolower((string) ($_SESSION['user_role'] ?? '')) === 'admin';
        if (!$isAdmin && (int) $post->post_author !== (int) ($_SESSION['user_id'] ?? 0)) {
            $this->abort(403, 'You can only modify your own posts.');
        }
    }
}
