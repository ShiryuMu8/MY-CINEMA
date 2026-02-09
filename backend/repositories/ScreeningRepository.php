<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Screening.php';

//Requêtes SQL séances
class ScreeningRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT 
                    s.id,
                    s.movie_id,
                    s.room_id,
                    s.start_time,
                    s.created_at,
                    m.title AS movie_title,
                    m.duration AS movie_duration,
                    r.name AS room_name,
                    r.type AS room_type
                FROM screenings s
                JOIN movies m ON s.movie_id = m.id
                JOIN rooms r ON s.room_id = r.id
                WHERE r.active = true
                ORDER BY s.start_time ASC";
        
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, Screening::class);
    }

    public function getByRoom(int $roomId): array
    {
        $sql = "SELECT 
                    s.id,
                    s.movie_id,
                    s.room_id,
                    s.start_time,
                    m.title AS movie_title,
                    m.duration AS movie_duration
                FROM screenings s
                JOIN movies m ON s.movie_id = m.id
                WHERE s.room_id = :room_id
                ORDER BY s.start_time ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['room_id' => $roomId]);
        return $stmt->fetchAll(PDO::FETCH_CLASS, Screening::class);
    }

    public function getByMovie(int $movieId): array
    {
        $sql = "SELECT 
                    s.id,
                    s.movie_id,
                    s.room_id,
                    s.start_time,
                    r.name AS room_name,
                    r.type AS room_type
                FROM screenings s
                JOIN rooms r ON s.room_id = r.id
                WHERE s.movie_id = :movie_id AND r.active = true
                ORDER BY s.start_time ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['movie_id' => $movieId]);
        return $stmt->fetchAll(PDO::FETCH_CLASS, Screening::class);
    }

    public function getById(int $id): ?Screening
    {
        $sql = "SELECT 
                    s.id,
                    s.movie_id,
                    s.room_id,
                    s.start_time,
                    s.created_at,
                    m.title AS movie_title,
                    m.duration AS movie_duration,
                    r.name AS room_name,
                    r.type AS room_type
                FROM screenings s
                JOIN movies m ON s.movie_id = m.id
                JOIN rooms r ON s.room_id = r.id
                WHERE s.id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        $result = $stmt->fetchObject(Screening::class);
        return $result ?: null;
    }

    public function create(Screening $screening): int
    {
        $sql = "INSERT INTO screenings (movie_id, room_id, start_time) 
                VALUES (:movie_id, :room_id, :start_time)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'movie_id' => $screening->movie_id,
            'room_id' => $screening->room_id,
            'start_time' => $screening->start_time
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, Screening $screening): bool
    {
        $sql = "UPDATE screenings 
                SET movie_id = :movie_id, 
                    room_id = :room_id, 
                    start_time = :start_time
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'movie_id' => $screening->movie_id,
            'room_id' => $screening->room_id,
            'start_time' => $screening->start_time
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM screenings WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function getMovieDuration(int $movieId): ?int
    {
        $sql = "SELECT duration FROM movies WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $movieId]);
        $movie = $stmt->fetch();

        return $movie ? (int) $movie['duration'] : null;
    }

    public function hasOverlap(int $roomId, string $startTime, int $duration, ?int $excludeId = null): bool
    {
        $endTime = date('Y-m-d H:i:s', strtotime($startTime) + ($duration * 60));
        
        $sql = "SELECT COUNT(*) as count 
                FROM screenings s
                JOIN movies m ON s.movie_id = m.id
                WHERE s.room_id = ?
                  AND s.id != ?
                  AND (
                      -- nouvelle séance commence pendant une séance existante
                      (? >= s.start_time AND ? < DATE_ADD(s.start_time, INTERVAL m.duration MINUTE))
                      OR
                      -- nouvelle séance se termine pendant une séance existante
                      (? > s.start_time AND ? <= DATE_ADD(s.start_time, INTERVAL m.duration MINUTE))
                      OR
                      -- nouvelle séance englobe complètement une séance existante
                      (? <= s.start_time AND ? >= DATE_ADD(s.start_time, INTERVAL m.duration MINUTE))
                  )";
        
        $stmt = $this->pdo->prepare($sql);
        
        $stmt->execute([
            $roomId,              
            $excludeId ?? 0,     
            $startTime,           
            $startTime,         
            $endTime,            
            $endTime,            
            $startTime,           
            $endTime              
        ]);
        
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
}