<?php
// Models/Movie.php
declare(strict_types=1);

namespace Models;

class Movie extends BaseModel
{
    private const TABLE = 'movies';

    public function getAll(array $filters = []): array
        {
            $sql = "
                SELECT DISTINCT
                    m.*,
                    s.name AS studio_name,
                    COALESCE(TRIM(CONCAT_WS(' ', d.first_name, d.last_name)), 'Ismeretlen rendező') AS director_name,
                    c.name AS category_name
                FROM movies m
                LEFT JOIN studios s ON m.studio_id = s.id
                LEFT JOIN directors d ON m.director_id = d.id
                LEFT JOIN categories c ON m.category_id = c.id
                WHERE 1=1";

        $params = [];

        if (!empty($filters['studio_id']))   { $sql .= " AND m.studio_id = ?";     $params[] = $filters['studio_id']; }
        if (!empty($filters['category_id'])) { $sql .= " AND m.category_id = ?";   $params[] = $filters['category_id']; }
        if (!empty($filters['title']))       { $sql .= " AND m.title LIKE ?";      $params[] = '%' . $filters['title'] . '%'; }
        if (!empty($filters['actor_id'])) {
            $sql .= " AND EXISTS (SELECT 1 FROM movie_actors ma WHERE ma.movie_id = m.id AND ma.actor_id = ?)";
            $params[] = $filters['actor_id'];
        }

        $sql .= " ORDER BY m.release_year DESC, m.title ASC";

        return $this->queryAll($sql, $params);
    }

    public function getById(int $id): ?array
    {
        $sql = "
            SELECT 
                m.*,
                s.name AS studio_name,
                COALESCE(TRIM(CONCAT_WS(' ', d.first_name, d.last_name)), 'Nincs rendező megadva') AS director_name,
                c.name AS category_name
            FROM movies m
            LEFT JOIN studios    s ON m.studio_id = s.id
            LEFT JOIN directors  d ON m.director_id = d.id
            LEFT JOIN categories c ON m.category_id = c.id
            WHERE m.id = ?
        ";

        $rows = $this->queryAll($sql, [$id]);
        return $rows[0] ?? null;
    }

    public function create(array $data, array $actors = []): int
    {
        $sql = "INSERT INTO " . self::TABLE . " 
                (title, release_year, studio_id, director_id, category_id, age_rating, language, is_subtitled, synopsis, poster_path, trailer_url)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $this->execute($sql, [
            $data['title'],
            $data['release_year'],
            $data['studio_id'],
            $data['director_id'],
            $data['category_id'],
            $data['age_rating'],
            $data['language'],
            $data['is_subtitled'] ?? 0,
            $data['synopsis'] ?? null,
            $data['poster_path'] ?? null,
            $data['trailer_url'] ?? null
        ]);

        $movieId = $this->lastInsertId();
        $this->syncActors($movieId, $actors);
        return $movieId;
    }

    public function update(int $id, array $data, array $actors = []): bool
    {
        $fields = [];
        $params = [];

        $allowed = ['title', 'release_year', 'studio_id', 'director_id', 'category_id', 'age_rating', 'language', 'is_subtitled', 'synopsis', 'poster_path', 'trailer_url'];
        foreach ($allowed as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = ?";
                $params[] = $data[$field];
            }
        }

        if (empty($fields))
            return false;

        $params[] = $id;
        $set = implode(', ', $fields);
        $sql = "UPDATE " . self::TABLE . " SET {$set} WHERE id = ?";

        $result = $this->execute($sql, $params);
        if ($result) {
            $this->syncActors($id, $actors);
        }
        return $result;
    }

    public function delete(int $id): bool
    {
        return $this->execute("DELETE FROM " . self::TABLE . " WHERE id = ?", [$id]);
    }

    private function syncActors(int $movieId, array $actors): void
    {
        $this->execute("DELETE FROM movie_actors WHERE movie_id = ?", [$movieId]);
        foreach ($actors as $actor) {
            $this->execute(
                "INSERT INTO movie_actors (movie_id, actor_id, character_name, is_lead_role) VALUES (?, ?, ?, ?)",
                [$movieId, $actor['actor_id'], $actor['character_name'] ?? null, $actor['is_lead_role'] ?? 0]
            );
        }
    }
}