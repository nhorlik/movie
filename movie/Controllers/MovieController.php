<?php
// Controllers/MovieController.php
declare(strict_types=1);

namespace Controllers;

use Models\Movie;
use Models\Studio;
use Models\Director;
use Models\Category;
use Models\Actor;
use Models\MovieActor;
use Models\Rating;

class MovieController
{
    private Movie $movie;
    private Studio $studio;
    private Director $director;
    private Category $category;
    private Actor $actor;
    private MovieActor $movieActor;
    private Rating $rating;

    public function __construct()
    {
        $this->movie = new Movie();
        $this->studio = new Studio();
        $this->director = new Director();
        $this->category = new Category();
        $this->actor = new Actor();
        $this->movieActor = new MovieActor();
        $this->rating = new Rating();
    }

    public function index(): void
{
    $filters = [
        'studio_id'   => $_GET['studio'] ?? null,
        'category_id' => $_GET['category'] ?? null,
        'actor_id'    => $_GET['actor'] ?? null,
        'title'       => $_GET['search'] ?? null
    ];

    $movies = $this->movie->getAll($filters);
    $studios = $this->studio->getAll();
    $categories = $this->category->getAll();
    $actors = $this->actor->getAll();

    // Átlagértékelés hozzáadása
    foreach ($movies as &$m) {
        $m['average_rating'] = $this->rating->getAverage((int)$m['id']);
        $m['rating_count']   = $this->rating->getCount((int)$m['id']);
    }
    unset($m); // EZ KELL! különben duplikálódhat

    require '../Views/movies/index.php';
}

    public function show(int $id): void
    {
        $movie = $this->movie->getById($id);
        if (!$movie) {
            http_response_code(404);
            echo "Film nem található.";
            return;
        }

        $actors = $this->movieActor->getActorsByMovie($id);
        $average = $this->rating->getAverage($id);
        $ratings = $this->rating->getByMovie($id);
        $hasRated = $this->rating->hasUserRated($id);

        require '../Views/movies/show.php';
    }

    public function rate(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rating'])) {
            $rating = (int) $_POST['rating'];
            $comment = trim($_POST['comment'] ?? '');

            if ($rating >= 1 && $rating <= 5) {
                $this->rating->create($id, $rating, $comment ?: null);
                $_SESSION['message'] = "Köszönjük az értékelésed! ⭐ Újra is értékelheted bármikor!";
            } else {
                $_SESSION['message'] = "Hibás értékelés (1-5 között adj pontot)!";
            }
        }

        header("Location: /show/{$id}");
        exit;
    }

    public function createForm(): void
    {
        $studios = $this->studio->getAll();
        $directors = $this->director->getAll();
        $categories = $this->category->getAll();
        $actors = $this->actor->getAll();
        require '../Views/movies/create.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /');
            exit;
        }

        $data = $_POST;
        $actors = [];

        if (isset($_POST['actors']) && is_array($_POST['actors'])) {
            foreach ($_POST['actors'] as $a) {
                if (!empty($a['actor_id'])) {
                    $actors[] = [
                        'actor_id' => (int) $a['actor_id'],
                        'character_name' => $a['character_name'] ?? null,
                        'is_lead_role' => isset($a['is_lead_role']) ? 1 : 0
                    ];
                }
            }
        }

        // Poszter feltöltés
        if (isset($_FILES['poster']) && $_FILES['poster']['error'] === 0) {
            $path = $this->uploadPoster($_FILES['poster']);
            if ($path) {
                $data['poster_path'] = $path;
            }
        }

        $this->movie->create($data, $actors);
        header('Location: /');
        exit;
    }

    private function uploadPoster(array $file): ?string
    {
        $targetDir = "../public/assets/images/posters/";
        $fileName = uniqid() . '_' . basename($file["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($file["tmp_name"], $targetFile)) {
            return "posters/{$fileName}";
        }
        return null;
    }
    public function edit(int $id): void
    {
        $movie = $this->movie->getById($id);
        if (!$movie) {
            http_response_code(404);
            echo "Film nem található.";
            return;
        }

        $studios = $this->studio->getAll();
        $directors = $this->director->getAll();
        $categories = $this->category->getAll();
        $actors = $this->actor->getAll();
        $movieActors = $this->movieActor->getActorsByMovie($id);

        require '../Views/movies/edit.php';
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /');
            exit;
        }

        $data = $_POST;
        $actors = [];

        if (isset($_POST['actors']) && is_array($_POST['actors'])) {
            foreach ($_POST['actors'] as $a) {
                if (!empty($a['actor_id'])) {
                    $actors[] = [
                        'actor_id' => (int) $a['actor_id'],
                        'character_name' => $a['character_name'] ?? null,
                        'is_lead_role' => isset($a['is_lead_role']) ? 1 : 0
                    ];
                }
            }
        }

        // Poszter csere (ha újat töltöttek fel)
        if (isset($_FILES['poster']) && $_FILES['poster']['error'] === 0) {
            $path = $this->uploadPoster($_FILES['poster']);
            if ($path) {
                $data['poster_path'] = $path;
            }
        }

        $this->movie->update($id, $data, $actors);
        header('Location: /');
        exit;
    }

    public function delete(int $id): void
    {
        $this->movie->delete($id);
        header('Location: /');
        exit;
    }
}