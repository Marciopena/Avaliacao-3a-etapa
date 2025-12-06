<?php
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/User.php';

class PostController {
    private $pdo;
    private $postModel;
    private $userModel;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->postModel = new Post($pdo);
        $this->userModel = new User($pdo);
    }

    public function feed() {
        session_start();

        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit;
        }

        $user = $this->userModel->findById($_SESSION['user_id']);
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['novo_post'])) {
            $conteudo = trim($_POST['conteudo']);

            if ($conteudo === '') {
                $errors[] = "O post não pode estar vazio.";
            } else {
                $this->postModel->create($_SESSION['user_id'], $conteudo);
                header("Location: feed.php");
                exit;
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['like_post_id'])) {
            $postId = $_POST['like_post_id'];

            if ($_POST['acao'] === 'curtir') {
                $this->postModel->like($postId);
            } else {
                $this->postModel->unlike($postId);
            }

            header("Location: feed.php");
            exit;
        }

        $posts = $this->postModel->getFeed($_SESSION['user_id']);

        include __DIR__ . '/../views/feed/index.php';
    }
}