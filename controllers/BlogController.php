<?php
require_once 'models/Post.php';
require_once 'vendor/autoload.php';

class BlogController {
    public function showAllPosts() {
        // 1. Отримуємо всі пости
        $posts = Post::getAll();

        // 2. Логіка ПОШУКУ
        $search = isset($_GET['q']) ? trim($_GET['q']) : '';
        
        if ($search !== '') {
            $query = mb_strtolower($search);
            // Фільтруємо масив (ВИПРАВЛЕНО ДЛЯ PHP 7.4)
            $posts = array_filter($posts, function($post) use ($query) {
                // Використовуємо strpos замість str_contains
                return (strpos(mb_strtolower($post->title), $query) !== false) || 
                       (strpos(mb_strtolower($post->content), $query) !== false);
            });
        }

        // 3. Логіка ПАГІНАЦІЇ
        $perPage = 3; 
        $totalPosts = count($posts);
        $totalPages = max(1, ceil($totalPosts / $perPage));
        
        $page = isset($_GET['page']) ? max(1, min((int)$_GET['page'], $totalPages)) : 1;
        
        $offset = ($page - 1) * $perPage;
        $posts = array_slice($posts, $offset, $perPage);

        $Parsedown = new Parsedown();

        include 'views/postsView.php';
    }
}
?>