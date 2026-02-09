<?php

require_once __DIR__ . '/../repositories/ScreeningRepository.php';
require_once __DIR__ . '/../services/ScreeningService.php';
require_once __DIR__ . '/../models/Screening.php';

//Actions séances (GET/POST/PUT/DELETE), HTTP

class ScreeningController
{
    private ScreeningRepository $screeningRepository;
    private ScreeningService $screeningService;

    public function __construct()
    {
        $this->screeningRepository = new ScreeningRepository();
        $this->screeningService = new ScreeningService();
    }

    public function getAll(): void
    {
        try {
            $screenings = $this->screeningRepository->getAll();
            
            http_response_code(200);
            echo json_encode($screenings);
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
            $screening = $this->screeningRepository->getById($id);

            if (!$screening) {
                http_response_code(404);
                echo json_encode(['error' => 'Séance introuvable']);
                return;
            }

            http_response_code(200);
            echo json_encode($screening);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
        }
    }

    public function getByRoom(): void
    {
        if (!isset($_GET['room_id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'room_id manquant']);
            return;
        }

        try {
            $roomId = (int) $_GET['room_id'];
            $screenings = $this->screeningRepository->getByRoom($roomId);
            
            http_response_code(200);
            echo json_encode($screenings);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
        }
    }

    public function getByMovie(): void
    {
        if (!isset($_GET['movie_id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'movie_id manquant']);
            return;
        }

        try {
            $movieId = (int) $_GET['movie_id'];
            $screenings = $this->screeningRepository->getByMovie($movieId);
            
            http_response_code(200);
            echo json_encode($screenings);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
        }
    }

    public function create(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        // Validation des données
        if (empty($data['movie_id']) || empty($data['room_id']) || empty($data['start_time'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Données manquantes (movie_id, room_id, start_time requis)']);
            return;
        }

        try {
            $movieId = (int) $data['movie_id'];
            $roomId = (int) $data['room_id'];
            $startTime = trim($data['start_time']);

            // Validation du format de date
            $dateTime = DateTime::createFromFormat('Y-m-d H:i:s', $startTime);
            if (!$dateTime || $dateTime->format('Y-m-d H:i:s') !== $startTime) {
                http_response_code(400);
                echo json_encode([
                    'error' => 'Format de date invalide',
                    'expected_format' => 'Y-m-d H:i:s (ex: 2025-02-15 14:30:00)'
                ]);
                return;
            }

            // Utiliser le SERVICE pour créer la séance (gère les conflits)
            $result = $this->screeningService->createScreening($movieId, $roomId, $startTime);

            if (!$result['success']) {
                http_response_code(409);
                echo json_encode([
                    'error' => $result['error']
                ]);
                return;
            }

            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Séance créée avec succès',
                'id' => $result['id']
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
        if (empty($data['movie_id']) || empty($data['room_id']) || empty($data['start_time'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Données manquantes (movie_id, room_id, start_time requis)']);
            return;
        }

        try {
            // Vérifier que la séance existe
            $existingScreening = $this->screeningRepository->getById($id);
            if (!$existingScreening) {
                http_response_code(404);
                echo json_encode(['error' => 'Séance introuvable']);
                return;
            }

            $movieId = (int) $data['movie_id'];
            $roomId = (int) $data['room_id'];
            $startTime = trim($data['start_time']);

            // Validation du format de date
            $dateTime = DateTime::createFromFormat('Y-m-d H:i:s', $startTime);
            if (!$dateTime || $dateTime->format('Y-m-d H:i:s') !== $startTime) {
                http_response_code(400);
                echo json_encode([
                    'error' => 'Format de date invalide',
                    'expected_format' => 'Y-m-d H:i:s (ex: 2025-02-15 14:30:00)'
                ]);
                return;
            }

            // Utiliser le SERVICE pour mettre à jour (gère les conflits)
            $result = $this->screeningService->updateScreening($id, $movieId, $roomId, $startTime);

            if (!$result['success']) {
                http_response_code(409);
                echo json_encode([
                    'error' => $result['error']
                ]);
                return;
            }

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Séance modifiée avec succès'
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
            // Vérifier que la séance existe
            $screening = $this->screeningRepository->getById($id);
            if (!$screening) {
                http_response_code(404);
                echo json_encode(['error' => 'Séance introuvable']);
                return;
            }

            // Supprimer via le repository
            $success = $this->screeningRepository->delete($id);

            if (!$success) {
                http_response_code(500);
                echo json_encode(['error' => 'Échec de la suppression']);
                return;
            }

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Séance supprimée avec succès'
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la suppression : ' . $e->getMessage()]);
        }
    }

    public function checkAvailability(): void
    {
        if (!isset($_GET['room_id']) || !isset($_GET['date'])) {
            http_response_code(400);
            echo json_encode(['error' => 'room_id et date requis']);
            return;
        }

        try {
            $roomId = (int) $_GET['room_id'];
            $date = $_GET['date'];

            // Validation du format de date
            $dateTime = DateTime::createFromFormat('Y-m-d', $date);
            if (!$dateTime || $dateTime->format('Y-m-d') !== $date) {
                http_response_code(400);
                echo json_encode([
                    'error' => 'Format de date invalide',
                    'expected_format' => 'Y-m-d (ex: 2025-02-15)'
                ]);
                return;
            }

            // Utiliser le SERVICE pour obtenir la disponibilité
            $availability = $this->screeningService->getRoomAvailability($roomId, $date);

            http_response_code(200);
            echo json_encode([
                'room_id' => $roomId,
                'date' => $date,
                'occupied_slots' => $availability
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
        }
    }
}