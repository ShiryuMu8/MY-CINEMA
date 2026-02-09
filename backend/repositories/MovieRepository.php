<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Movie.php';

//Requêtes SQL films
class MovieRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM movies ORDER BY created_at DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, Movie::class);
    }

    public function getAllPaginated(int $page = 1, int $limit = 10): array
    {
        $offset = ($page - 1) * $limit;

        // Compter le nombre total de films
        $sqlCount = "SELECT COUNT(*) as total FROM movies";
        $stmtCount = $this->pdo->query($sqlCount);
        $total = $stmtCount->fetch()['total'];

        // Récupérer les films de la page
        $sql = "SELECT * FROM movies ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $movies = $stmt->fetchAll(PDO::FETCH_CLASS, Movie::class);

        return [
            'data' => $movies,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => (int) $total,
                'total_pages' => ceil($total / $limit)
            ]
        ];
    }

    public function getById(int $id): ?Movie
    {
        $sql = "SELECT * FROM movies WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        $result = $stmt->fetchObject(Movie::class);
        return $result ?: null;
    }

    public function create(Movie $movie): int
    {
        $sql = "INSERT INTO movies (title, description, duration, release_year, genre, director) 
                VALUES (:title, :description, :duration, :release_year, :genre, :director)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'title' => $movie->title,
            'description' => $movie->description,
            'duration' => $movie->duration,
            'release_year' => $movie->release_year,
            'genre' => $movie->genre,
            'director' => $movie->director
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, Movie $movie): bool
    {
        $sql = "UPDATE movies 
                SET title = :title, 
                    description = :description, 
                    duration = :duration, 
                    release_year = :release_year, 
                    genre = :genre, 
                    director = :director
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'title' => $movie->title,
            'description' => $movie->description,
            'duration' => $movie->duration,
            'release_year' => $movie->release_year,
            'genre' => $movie->genre,
            'director' => $movie->director
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM movies WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function hasScreenings(int $id): bool
    {
        $sql = "SELECT COUNT(*) as count FROM screenings WHERE movie_id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();

        return $result['count'] > 0;
    }
}