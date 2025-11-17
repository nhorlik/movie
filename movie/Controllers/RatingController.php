<?php
declare(strict_types=1);
namespace Controllers;

use Models\Rating;

class RatingController
{
    private Rating $rating;

    public function __construct()
    {
        $this->rating = new Rating();
    }

    public function index(): void
    {
        $ratings = $this->rating->getAllWithMovieTitle(); // így biztonságos és szép
        require '../Views/ratings/index.php';
    }

    public function delete(int $id): void
    {
        $this->rating->delete($id);
        $_SESSION['message'] = "Értékelés törölve!";
        header('Location: /ratings');
        exit;
    }
}