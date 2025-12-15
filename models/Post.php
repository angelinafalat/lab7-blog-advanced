<?php
class Post {
    public $title;
    public $content;
    public $created_at;

    public function __construct($title, $content, $created_at = null) {
        $this->title = $title;
        $this->content = $content;
        $this->created_at = $created_at ?? date('d.m.Y');
    }

    public static function getAll() {
        return [
            new Post("1. Перший пост", "Це **перший** пост у нашому блозі.", "01.12.2025"),
            new Post("2. MVC у PHP", "MVC допомагає *структурувати* код.", "02.12.2025"),
            new Post("3. Composer", "Менеджер залежностей для `PHP`.", "03.12.2025"),
            new Post("4. GitHub", "Сервіс для зберігання коду.", "04.12.2025"),
            new Post("5. Пагінація", "Розбиття контенту на сторінки.", "05.12.2025"),
            new Post("6. Parsedown", "Бібліотека для обробки Markdown.", "06.12.2025"),
            new Post("7. Search", "Пошук дозволяє фільтрувати записи.", "07.12.2025"),
            new Post("8. Фінал", "Ми завершили налаштування блогу!", "08.12.2025"),
        ];
    }
}
?>