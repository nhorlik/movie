<?php
declare(strict_types=1);
namespace Controllers;

use Models\Category;

class CategoryController
{
    private Category $category;

    public function __construct()
    {
        $this->category = new Category();
    }

    public function index(): void
    {
        $categories = $this->category->getAll();
        require '../Views/categories/index.php';
    }

    public function create(): void
    {
        require '../Views/categories/create.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name'])) {
            $this->category->create($_POST);
            $_SESSION['message'] = "Kategória létrehozva!";
        }
        header('Location: /categories');
        exit;
    }

    public function edit(int $id): void
    {
        $category = $this->category->getById($id);
        if (!$category) {
            http_response_code(404);
            echo "Kategória nem található.";
            exit;
        }
        require '../Views/categories/edit.php';
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name'])) {
            $this->category->update($id, $_POST);
            $_SESSION['message'] = "Kategória frissítve!";
        }
        header('Location: /categories');
        exit;
    }

    public function delete(int $id): void
    {
        try {
            $this->category->delete($id);
            $_SESSION['message'] = "Kategória törölve!";
        } catch (\PDOException $e) {
            $_SESSION['error'] = "Nem törölhető: van film ebben a kategóriában!";
        }
        header('Location: /categories');
        exit;
    }
}