<?php

namespace OpenTutorials;

/**
 * Repository for topic data access and query building.
 */
class TopicRepository
{
    private \PDO $pdo;

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Sanitize and validate a topic ID.
     *
     * @return int|null The sanitized integer ID, or null if invalid.
     */
    public static function sanitizeId($id): ?int
    {
        if ($id === null || $id === '') {
            return null;
        }

        $filtered = filter_var($id, FILTER_VALIDATE_INT);

        if ($filtered === false || $filtered <= 0) {
            return null;
        }

        return $filtered;
    }

    /**
     * Build the SQL query for fetching a single topic by ID.
     * Uses a parameterized placeholder for safety.
     */
    public static function buildTopicQuery(): string
    {
        return 'SELECT * FROM topic WHERE id = :id';
    }

    /**
     * Build the SQL query for listing all topics.
     */
    public static function buildListQuery(): string
    {
        return 'SELECT id, title FROM topic';
    }

    /**
     * Fetch a single topic by its ID.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(self::buildTopicQuery());
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $result !== false ? $result : null;
    }

    /**
     * Fetch all topics (id and title only).
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->query(self::buildListQuery());

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
