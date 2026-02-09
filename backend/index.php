<?php

// Point entrée, routing vers controllers, il est l'API

// CORS pour le frontend
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/controllers/MovieController.php';
require_once __DIR__ . '/controllers/RoomController.php';
require_once __DIR__ . '/controllers/ScreeningController.php';

$action = $_GET['action'] ?? null;
$method = $_SERVER['REQUEST_METHOD'];

function notFound(string $message = 'Route non trouvée'): void
{
    http_response_code(404);
    echo json_encode(['error' => $message]);
    exit();
}

function methodNotAllowed(): void
{
    http_response_code(405);
    echo json_encode(['error' => 'Méthode HTTP non autorisée']);
    exit();
}

try {
    if ($action === null) {
        http_response_code(200);
        echo json_encode([
            'name' => 'My Cinema API',
            'version' => '1.0.0',
            'endpoints' => [
                'movies' => '/index.php?action=movies',
                'rooms' => '/index.php?action=rooms',
                'screenings' => '/index.php?action=screenings'
            ],
            'documentation' => 'Consultez le README.md pour plus d\'informations'
        ]);
        exit();
    }

    // ROUTES FILMS
    if ($action === 'movies') {
        $controller = new MovieController();
        // GET
        if ($method === 'GET') {
            if (isset($_GET['paginated'])) {
                $controller->getAllPaginated();
            }
            elseif (isset($_GET['id'])) {
                $controller->getById();
            }
            else {
                $controller->getAll();
            }
        }

        // POST 
        elseif ($method === 'POST') {
            $controller->create();
        }
        // PUT
        elseif ($method === 'PUT') {
            $controller->update();
        }
        // DELETE
        elseif ($method === 'DELETE') {
            $controller->delete();
        }
        // Autre Méthode
        else {
            methodNotAllowed();
        }

        exit();
    }

    // ROUTES SALLES
    if ($action === 'rooms') {
        $controller = new RoomController();

        // GET
        if ($method === 'GET') {
            // GET 
            if (isset($_GET['include_inactive'])) {
                $controller->getAllIncludingInactive();
            }
            // GET 
            elseif (isset($_GET['id'])) {
                $controller->getById();
            }
            // GET 
            else {
                $controller->getAll();
            }
        }
        // POST
        elseif ($method === 'POST') {
            // POST 
            if (isset($_GET['id']) && isset($_GET['restore'])) {
                $controller->restore();
            }
            // POST
            else {
                $controller->create();
            }
        }
        // PUT
        elseif ($method === 'PUT') {
            $controller->update();
        }
        // DELETE
        elseif ($method === 'DELETE') {
            $controller->delete();
        }
        // autre méthode
        else {
            methodNotAllowed();
        }

        exit();
    }

    // ROUTES SÉANCES
    if ($action === 'screenings') {
        $controller = new ScreeningController();

        // GET
        if ($method === 'GET') {
            // GET
            if (isset($_GET['check_availability'])) {
                $controller->checkAvailability();
            }
            // GET
            elseif (isset($_GET['room_id'])) {
                $controller->getByRoom();
            }
            // GET
            elseif (isset($_GET['movie_id'])) {
                $controller->getByMovie();
            }
            // GET
            elseif (isset($_GET['id'])) {
                $controller->getById();
            }
            // GET
            else {
                $controller->getAll();
            }
        }
        // POST
        elseif ($method === 'POST') {
            $controller->create();
        }
        // PUT
        elseif ($method === 'PUT') {
            $controller->update();
        }
        // DELETE
        elseif ($method === 'DELETE') {
            $controller->delete();
        }
        // autre méthode
        else {
            methodNotAllowed();
        }

        exit();
    }

    // Route non trouvée
    notFound('Action non reconnue : ' . htmlspecialchars($action));

} catch (Exception $e) {
    // Gestion des erreurs
    http_response_code(500);
    echo json_encode([
        'error' => 'Erreur serveur',
        'message' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
}