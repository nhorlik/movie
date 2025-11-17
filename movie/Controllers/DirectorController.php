<?php
declare(strict_types=1);
namespace Controllers;

use Models\Director;

class DirectorController
{
    private Director $director;

    public function __construct()
    {
        $this->director = new Director();
    }

    public function index(): void
    {
        $directors = $this->director->getAll();
        require '../Views/directors/index.php';
    }

    public function create(): void
    {
        require '../Views/directors/create.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['first_name']) && !empty($_POST['last_name'])) {
            $this->director->create($_POST);
            $_SESSION['message'] = "Rendező sikeresen létrehozva!";
        } else {
            $_SESSION['error'] = "Hiányzó adatok!";
        }
        header('Location: /directors');
        exit;
    }

    public function edit(int $id): void
    {
        $director = $this->director->getById($id);
        if (!$director) {
            http_response_code(404);
            echo "Rendező nem található.";
            exit;
        }
        require '../Views/directors/edit.php';
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['first_name']) && !empty($_POST['last_name'])) {
            $this->director->update($id, $_POST);
            $_SESSION['message'] = "Rendező sikeresen frissítve!";
        } else {
            $_SESSION['error'] = "Hiányzó adatok!";
        }
        header('Location: /directors');
        exit;
    }

    public function delete(int $id): void
    {
        try {
            $this->director->delete($id);
            $_SESSION['message'] = "Rendező törölve!";
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                $_SESSION['error'] = "Nem törölhető: ennek a rendezőnek van filmje!";
            } else {
                $_SESSION['error'] = "Hiba történt a törléskor.";
            }
        }
        header('Location: /directors');
        exit;
    }
}