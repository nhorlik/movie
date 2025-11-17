<?php
// Models/Actor.php
declare(strict_types=1);

namespace Models;

class Actor extends BaseModel
{
    private const TABLE = 'actors';

    public function getAll(): array
    {
        $sql = "SELECT *, CONCAT(first_name, ' ', last_name) AS full_name FROM " . self::TABLE . " ORDER BY last_name, first_name";
        return $this->queryAll($sql);
    }

    public function getById(int $id): ?array
    {
        $sql = "SELECT *, CONCAT(first_name, ' ', last_name) AS full_name FROM " . self::TABLE . " WHERE id = ?";
        return $this->queryOne($sql, [$id]);
    }

    public function create(array $data): int
    {
        $this->execute("INSERT INTO " . self::TABLE . " (first_name, last_name, birth_date, nationality) VALUES (?, ?, ?, ?)", [
            $data['first_name'],
            $data['last_name'],
            $data['birth_date'] ?? null,
            $data['nationality'] ?? null
        ]);
        return $this->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = [];

        foreach (['first_name', 'last_name', 'birth_date', 'nationality'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = ?";
                $params[] = $data[$field];
            }
        }

        if (empty($fields))
            return false;

        $params[] = $id;
        $set = implode(', ', $fields);
        return $this->execute("UPDATE " . self::TABLE . " SET {$set} WHERE id = ?", $params);
    }

    public function delete(int $id): bool
    {
        $check = $this->queryOne("SELECT 1 FROM movie_actors WHERE actor_id = ? LIMIT 1", [$id]);
        if ($check)
            return false;

        return $this->execute("DELETE FROM " . self::TABLE . " WHERE id = ?", [$id]);
    }

    public function searchByName(string $term): array
    {
        $sql = "SELECT *, CONCAT(first_name, ' ', last_name) AS full_name 
                FROM " . self::TABLE . " 
                WHERE CONCAT(first_name, ' ', last_name) LIKE ? 
                ORDER BY last_name, first_name";
        return $this->queryAll($sql, ["%{$term}%"]);
    }
}