<?php

require_once __DIR__ . '/../repositories/MovieRepository.php';
require_once __DIR__ . '/../models/Movie.php';

// Actions films (GET/POST/PUT/DELETE), HTTP
class MovieController
{
    private MovieRepository $movieRepository;

    public function __construct()
    {
        $this->movieRepository = new MovieRepository();
    }

    public function getAll(): void
    {
        try {
            $movies = $this->movieRepository->getAll();
            
            http_response_code(200);
            echo json_encode($movies);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
        }
    }

    public function getAllPaginated(): void
    {
        try {
            $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 10;

            $result = $this->movieRepository->getAllPaginated($page, $limit);
            
            http_response_code(200);
            echo json_encode($result);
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
            $movie = $this->movieRepository->getById($id);

            if (!$movie) {
                http_response_code(404);
                echo json_encode(['error' => 'Film introuvable']);
                return;
            }

            http_response_code(200);
            echo json_encode($movie);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
        }
    }

    public function create(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['title']) || empty($data['duration']) || empty($data['release_year'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Données manquantes (title, duration, release_year requis)']);
            return;
        }

        try {
            // Créer l'objet Movie
            $movie = new Movie();
            $movie->title = trim($data['title']);
            $movie->description = isset($data['description']) ? trim($data['description']) : null;
            $movie->duration = (int) $data['duration'];
            $movie->release_year = (int) $data['release_year'];
            $movie->genre = isset($data['genre']) ? trim($data['genre']) : null;
            $movie->director = isset($data['director']) ? trim($data['director']) : null;

            // Validation supplémentaire
            if ($movie->duration <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'La durée doit être supérieure à 0']);
                return;
            }

            if ($movie->release_year < 1800 || $movie->release_year > 2100) {
                http_response_code(400);
                echo json_encode(['error' => 'Année de sortie invalide']);
                return;
            }

            // Créer via le repository
            $id = $this->movieRepository->create($movie);

            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Film créé avec succès',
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
        if (empty($data['title']) || empty($data['duration']) || empty($data['release_year'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Données manquantes (title, duration, release_year requis)']);
            return;
        }

        try {
            // Vérifier que le film existe
            $existingMovie = $this->movieRepository->getById($id);
            if (!$existingMovie) {
                http_response_code(404);
                echo json_encode(['error' => 'Film introuvable']);
                return;
            }

            // Créer l'objet Movie avec les nouvelles données
            $movie = new Movie();
            $movie->title = trim($data['title']);
            $movie->description = isset($data['description']) ? trim($data['description']) : null;
            $movie->duration = (int) $data['duration'];
            $movie->release_year = (int) $data['release_year'];
            $movie->genre = isset($data['genre']) ? trim($data['genre']) : null;
            $movie->director = isset($data['director']) ? trim($data['director']) : null;

            // Validation supplémentaire
            if ($movie->duration <= 0) {
                http_response_code(400);
                echo json_encode(['error' => 'La durée doit être supérieure à 0']);
                return;
            }

            if ($movie->release_year < 1800 || $movie->release_year > 2100) {
                http_response_code(400);
                echo json_encode(['error' => 'Année de sortie invalide']);
                return;
            }

            // Mettre à jour via le repository
            $success = $this->movieRepository->update($id, $movie);

            if (!$success) {
                http_response_code(500);
                echo json_encode(['error' => 'Échec de la mise à jour']);
                return;
            }

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Film modifié avec succès'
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
            // Vérifier que le film existe
            $movie = $this->movieRepository->getById($id);
            if (!$movie) {
                http_response_code(404);
                echo json_encode(['error' => 'Film introuvable']);
                return;
            }

            // Vérifier s'il y a des séances associées
            if ($this->movieRepository->hasScreenings($id)) {
                http_response_code(409);
                echo json_encode([
                    'error' => 'Impossible de supprimer ce film',
                    'reason' => 'Des séances sont associées à ce film'
                ]);
                return;
            }

            // Supprimer via le repository
            $success = $this->movieRepository->delete($id);

            if (!$success) {
                http_response_code(500);
                echo json_encode(['error' => 'Échec de la suppression']);
                return;
            }

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Film supprimé avec succès'
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la suppression : ' . $e->getMessage()]);
        }
    }
}