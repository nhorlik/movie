<?php
// Models/Studio.php
declare(strict_types=1);

namespace Models;

class Studio extends BaseModel
{
    private const TABLE = 'studios';

    public function getAll(): array
    {
        $sql = "SELECT * FROM " . self::TABLE . " ORDER BY name ASC";
        return $this->queryAll($sql);
    }

    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM " . self::TABLE . " WHERE id = ?";
        return $this->queryOne($sql, [$id]);
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO " . self::TABLE . " (name, founded_year, country) VALUES (?, ?, ?)";
        $this->execute($sql, [
            $data['name'],
            $data['founded_year'] ?? null,
            $data['country'] ?? null
        ]);
        return $this->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = [];

        if (isset($data['name'])) {
            $fields[] = "name = ?";
            $params[] = $data['name'];
        }
        if (array_key_exists('founded_year', $data)) {
            $fields[] = "founded_year = ?";
            $params[] = $data['founded_year'];
        }
        if (array_key_exists('country', $data)) {
            $fields[] = "country = ?";
            $params[] = $data['country'];
        }

        if (empty($fields)) {
            return false;
        }

        $params[] = $id;
        $setClause = implode(', ', $fields);
        $sql = "UPDATE " . self::TABLE . " SET {$setClause} WHERE id = ?";

        return $this->execute($sql, $params);
    }

    public function delete(int $id): bool
    {
        $check = $this->queryOne("SELECT 1 FROM movies WHERE studio_id = ? LIMIT 1", [$id]);
        if ($check) {
            return false;
        }
        $sql = "DELETE FROM " . self::TABLE . " WHERE id = ?";
        return $this->execute($sql, [$id]);
    }

    public function searchByName(string $term): array
    {
        $sql = "SELECT * FROM " . self::TABLE . " WHERE name LIKE ? ORDER BY name";
        return $this->queryAll($sql, ["%{$term}%"]);
    }
}