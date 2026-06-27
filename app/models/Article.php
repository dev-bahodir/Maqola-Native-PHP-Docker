<?php

class Article
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Maqola qo'shish
     */
    public function create(string $title, string $author): bool
    {
        $sql = "INSERT INTO articles(title, author)
                VALUES(:title, :author)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':title' => $title,
            ':author' => $author
        ]);
    }

    /**
     * Barcha maqolalarni olish
     */
    public function all(): array
    {
        $sql = "SELECT *
                FROM articles
                ORDER BY created_at DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    /**
     * Qidirish
     */
    public function search(string $keyword): array
    {
        $sql = "SELECT *
                FROM articles
                WHERE title LIKE :keyword
                ORDER BY created_at DESC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':keyword' => "%{$keyword}%"
        ]);

        return $stmt->fetchAll();
    }

    /**
     * O'chirish
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM articles
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}