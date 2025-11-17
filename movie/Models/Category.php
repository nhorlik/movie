<?php
// Models/Category.php
declare(strict_types=1);

namespace Models;

class Category extends BaseModel
{
    private const TABLE = 'categories';

    public function getAll(): array
    {
        return $this->queryAll("SELECT * FROM " . self::TABLE . " ORDER BY name");
    }

    public function getById(int $id): ?array
    {
        return $this->queryOne("SELECT * FROM " . self::TABLE . " WHERE id = ?", [$id]);
    }

    public function create(array $data): int
    {
        $this->execute("INSERT INTO " . self::TABLE . " (name, description) VALUES (?, ?)", [
            $data['name'],
            $data['description'] ?? null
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
        if (array_key_exists('description', $data)) {
            $fields[] = "description = ?";
            $params[] = $data['description'];
        }

        if (empty($fields))
            return false;

        $params[] = $id;
        $set = implode(', ', $fields);
        return $this->execute("UPDATE " . self::TABLE . " SET {$set} WHERE id = ?", $params);
    }

    public function delete(int $id): bool
    {
        $check = $this->queryOne("SELECT 1 FROM movies WHERE category_id = ? LIMIT 1", [$id]);
        if ($check)
            return false;

        return $this->execute("DELETE FROM " . self::TABLE . " WHERE id = ?", [$id]);
    }
}