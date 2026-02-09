<?php

require_once __DIR__ . '/../repositories/RoomRepository.php';
require_once __DIR__ . '/../models/Room.php';

//Actions salles (GET/POST/PUT/DELETE), HTTP
class RoomController
{
    private RoomRepository $roomRepository;

    public function __construct()
    {
        $this->roomRepository = new RoomRepository();
    }

    public function getAll(): void
    {
        try {
            $rooms = $this->roomRepository->getAll();
            
            http_response_code(200);
            echo json_encode($rooms);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
        }
    }

    public function getAllIncludingInactive(): void
    {
        try {
            $rooms = $this->roomRepository->getAllIncludingInactive();
            
            http_response_code(200);
            echo json_encode($rooms);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
        }
    }

    public function getById(): void
    {
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID manquant']);
            return;
        }

        try {
            $id = (int) $_GET['id'];
            $room = $this->roomRepository->getById($id);

            if (!$room) {
                http_response_code(404);
                echo json_encode(['error' => 'Salle introuvable']);
                return;
            }

            http_response_code(200);
            echo json_encode($room);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
        }
    }

    public function create(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        // Validation des données
        if (empty($data['name']) || empty($data['capacity'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Données manquantes (name, capacity requis)']);
            return;
        }

        try {
            // Créer l'objet Room
            $room = new Room();
            $room->name = trim($data['name']);
            $room->capacity = (int) $data['capacity'];
            $room->type = isset($data['type']) ? trim($data['type']) : null;

            // Validation supplémentaire
            if ($room->capacity <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'La capacité doit être supérieure à 0']);
                return;
            }

            // Créer via le repository
            $id = $this->roomRepository->create($room);

            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Salle créée avec succès',
                'id' => $id
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la création : ' . $e->getMessage()]);
        }
    }

    public function update(): void
    {
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID manquant']);
            return;
        }

        $id = (int) $_GET['id'];
        $data = json_decode(file_get_contents('php://input'), true);

        // Validation des données
        if (empty($data['name']) || empty($data['capacity'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Données manquantes (name, capacity requis)']);
            return;
        }

        try {
            // Vérifier que la salle existe
            $existingRoom = $this->roomRepository->getById($id);
            if (!$existingRoom) {
                http_response_code(404);
                echo json_encode(['error' => 'Salle introuvable']);
                return;
            }

            // Créer l'objet Room avec les nouvelles données
            $room = new Room();
            $room->name = trim($data['name']);
            $room->capacity = (int) $data['capacity'];
            $room->type = isset($data['type']) ? trim($data['type']) : null;

            // Validation supplémentaire
            if ($room->capacity <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'La capacité doit être supérieure à 0']);
                return;
            }

            // Mettre à jour via le repository
            $success = $this->roomRepository->update($id, $room);

            if (!$success) {
                http_response_code(500);
                echo json_encode(['error' => 'Échec de la mise à jour']);
                return;
            }

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Salle modifiée avec succès'
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la mise à jour : ' . $e->getMessage()]);
        }
    }
    public function delete(): void
    {
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID manquant']);
            return;
        }

        $id = (int) $_GET['id'];

        try {
            // Vérifier que la salle existe
            $room = $this->roomRepository->getById($id);
            if (!$room) {
                http_response_code(404);
                echo json_encode(['error' => 'Salle introuvable']);
                return;
            }

            // Vérifier si la salle est déjà inactive
            if (!$room->active) {
                http_response_code(400);
                echo json_encode(['error' => 'Cette salle est déjà désactivée']);
                return;
            }

            // Vérifier s'il y a des séances futures
            if ($this->roomRepository->hasFutureScreenings($id)) {
                http_response_code(409);
                echo json_encode([
                    'error' => 'Impossible de désactiver cette salle',
                    'reason' => 'Des séances futures sont planifiées dans cette salle',
                    'suggestion' => 'Supprimez d\'abord les séances futures'
                ]);
                return;
            }

            // Soft delete via le repository
            $success = $this->roomRepository->softDelete($id);

            if (!$success) {
                http_response_code(500);
                echo json_encode(['error' => 'Échec de la désactivation']);
                return;
            }

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Salle désactivée avec succès'
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la désactivation : ' . $e->getMessage()]);
        }
    }

    public function restore(): void
    {
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID manquant']);
            return;
        }

        $id = (int) $_GET['id'];

        try {
            // Vérifier que la salle existe
            $room = $this->roomRepository->getById($id);
            if (!$room) {
                http_response_code(404);
                echo json_encode(['error' => 'Salle introuvable']);
                return;
            }

            // Vérifier si la salle est déjà active
            if ($room->active) {
                http_response_code(400);
                echo json_encode(['error' => 'Cette salle est déjà active']);
                return;
            }

            // Réactiver via le repository
            $success = $this->roomRepository->restore($id);

            if (!$success) {
                http_response_code(500);
                echo json_encode(['error' => 'Échec de la réactivation']);
                return;
            }

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Salle réactivée avec succès'
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la réactivation : ' . $e->getMessage()]);
        }
    }
}