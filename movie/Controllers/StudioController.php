<?php
// Controllers/StudioController.php
declare(strict_types=1);

namespace Controllers;

use Models\Studio;

class StudioController
{
    private Studio $studio;

    public function __construct()
    {
        $this->studio = new Studio();
    }

    public function index(): void
    {
        $studios = $this->studio->getAll();
        require '../Views/studios/index.php';
    }

    public function create(): void
    {
        require '../Views/studios/create.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name'])) {
            $this->studio->create($_POST);
        }

        // CSAK EGYSZER HEADER + EXIT!
        header('Location: /studios');
        exit;
    }

    public function edit(int $id): void
    {
        $studio = $this->studio->getById($id);
        if (!$studio) {
            http_response_code(404);
            echo "Stúdió nem található.";
            exit;
        }
        require '../Views/studios/edit.php';
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name'])) {
            $this->studio->update($id, $_POST);
        }
        header('Location: /studios');
        exit;
    }

    public function delete(int $id): void
    {
        $this->studio->delete($id); // ha van filmje, a MySQL hiba miatt nem törli (ON DELETE RESTRICT)
        header('Location: /studios');
        exit;
    }
}