<?php
// Models/MovieActor.php
declare(strict_types=1);

namespace Models;

class MovieActor extends BaseModel
{
    private const TABLE = 'movie_actors';

    public function getActorsByMovie(int $movieId): array
    {
        $sql = "SELECT a.*, ma.character_name, ma.is_lead_role 
                FROM " . self::TABLE . " ma
                JOIN actors a ON ma.actor_id = a.id
                WHERE ma.movie_id = ?
                ORDER BY ma.is_lead_role DESC, a.last_name";
        return $this->queryAll($sql, [$movieId]);
    }

    public function addActorToMovie(int $movieId, int $actorId, ?string $character = null, bool $isLead = false): bool
    {
        $sql = "INSERT INTO " . self::TABLE . " (movie_id, actor_id, character_name, is_lead_role) 
                VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE character_name = VALUES(character_name), is_lead_role = VALUES(is_lead_role)";
        return $this->execute($sql, [$movieId, $actorId, $character, $isLead]);
    }

    public function removeActorFromMovie(int $movieId, int $actorId): bool
    {
        return $this->execute("DELETE FROM " . self::TABLE . " WHERE movie_id = ? AND actor_id = ?", [$movieId, $actorId]);
    }

    public function getMoviesByActor(int $actorId): array
    {
        $sql = "SELECT m.* FROM movies m
                JOIN " . self::TABLE . " ma ON m.id = ma.movie_id
                WHERE ma.actor_id = ?
                ORDER BY m.release_year DESC, m.title";
        return $this->queryAll($sql, [$actorId]);
    }
}