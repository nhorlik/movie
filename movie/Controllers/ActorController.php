<?php
declare(strict_types=1);
namespace Controllers;

use Models\Actor;

class ActorController
{
    private Actor $actor;

    public function __construct()
    {
        $this->actor = new Actor();
    }

    public function index(): void
    {
        $actors = $this->actor->getAll();
        require '../Views/actors/index.php';
    }

    public function create(): void
    {
        require '../Views/actors/create.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['first_name']) && !empty($_POST['last_name'])) {
            $this->actor->create($_POST);
            $_SESSION['message'] = "Színész létrehozva!";
        }
        header('Location: /actors');
        exit;
    }

    public function edit(int $id): void
    {
        $actor = $this->actor->getById($id);
        if (!$actor) {
            http_response_code(404);
            echo "Színész nem található.";
            exit;
        }
        require '../Views/actors/edit.php';
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['first_name']) && !empty($_POST['last_name'])) {
            $this->actor->update($id, $_POST);
            $_SESSION['message'] = "Színész frissítve!";
        }
        header('Location: /actors');
        exit;
    }

    public function delete(int $id): void
    {
        try {
            $this->actor->delete($id);
            $_SESSION['message'] = "Színész törölve!";
        } catch (\PDOException $e) {
            $_SESSION['error'] = "Nem törölhető: szerepel filmben!";
        }
        header('Location: /actors');
        exit;
    }
}