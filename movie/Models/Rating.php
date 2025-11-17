<?php
// Models/Rating.php
declare(strict_types=1);

namespace Models;

class Rating extends BaseModel
{
    private const TABLE = 'ratings';

    public function getByMovie(int $movieId): array
    {
        return $this->queryAll("SELECT * FROM " . self::TABLE . " WHERE movie_id = ? ORDER BY created_at DESC", [$movieId]);
    }

    public function getAverage(int $movieId): ?float
    {
        $result = $this->queryOne("SELECT AVG(rating) as avg_rating FROM " . self::TABLE . " WHERE movie_id = ?", [$movieId]);
        return $result['avg_rating'] ? round((float) $result['avg_rating'], 2) : null;
    }

    public function getCount(int $movieId): int
    {
        $result = $this->queryOne("SELECT COUNT(*) as count FROM " . self::TABLE . " WHERE movie_id = ?", [$movieId]);
        return (int) $result['count'];
    }

    public function create(int $movieId, int $rating, ?string $comment = null, ?string $userIp = null): bool
    {
        $userIp = $userIp ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        
        $sql = "INSERT INTO " . self::TABLE . " (movie_id, user_ip, rating, comment, created_at) 
                VALUES (?, ?, ?, ?, NOW())";
        
        return $this->execute($sql, [$movieId, $userIp, $rating, $comment]);
    }

    public function hasUserRated(int $movieId, ?string $userIp = null): bool
    {
        return false;
    }
    public function getAllWithMovieTitle(): array
    {
        $sql = "
            SELECT 
                r.*, 
                m.title 
            FROM " . self::TABLE . " r 
            JOIN movies m ON r.movie_id = m.id 
            ORDER BY r.created_at DESC
        ";
        return $this->queryAll($sql);
    }

    public function delete(int $id): bool
    {
        return $this->execute("DELETE FROM " . self::TABLE . " WHERE id = ?", [$id]);
    }
}