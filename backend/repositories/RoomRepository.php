<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Room.php';

//Requêtes SQL salles

class RoomRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM rooms WHERE active = true ORDER BY name ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, Room::class);
    }

    public function getAllIncludingInactive(): array
    {
        $sql = "SELECT * FROM rooms ORDER BY active DESC, name ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, Room::class);
    }

    public function getById(int $id): ?Room
    {
        $sql = "SELECT * FROM rooms WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        $result = $stmt->fetchObject(Room::class);
        return $result ?: null;
    }

    public function create(Room $room): int
    {
        $sql = "INSERT INTO rooms (name, capacity, type) 
                VALUES (:name, :capacity, :type)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'name' => $room->name,
            'capacity' => $room->capacity,
            'type' => $room->type
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, Room $room): bool
    {
        $sql = "UPDATE rooms 
                SET name = :name, 
                    capacity = :capacity, 
                    type = :type
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'name' => $room->name,
            'capacity' => $room->capacity,
            'type' => $room->type
        ]);

        return $stmt->rowCount() > 0;
    }

    public function softDelete(int $id): bool
    {
        $sql = "UPDATE rooms SET active = false WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function restore(int $id): bool
    {
        $sql = "UPDATE rooms SET active = true WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function hasFutureScreenings(int $id): bool
    {
        $sql = "SELECT COUNT(*) as count FROM screenings 
                WHERE room_id = :id AND start_time > NOW()";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();

        return $result['count'] > 0;
    }
}