<?php

require_once __DIR__ . '/../repositories/ScreeningRepository.php';
require_once __DIR__ . '/../repositories/MovieRepository.php';
require_once __DIR__ . '/../models/Screening.php';

//Détection conflits horaires
class ScreeningService
{
    private ScreeningRepository $screeningRepository;
    private MovieRepository $movieRepository;

    public function __construct()
    {
        $this->screeningRepository = new ScreeningRepository();
        $this->movieRepository = new MovieRepository();
    }

    public function canCreateScreening(int $roomId, int $movieId, string $startTime, ?int $excludeId = null): array
    {
        $movie = $this->movieRepository->getById($movieId);
        
        if (!$movie) {
            return [
                'valid' => false, 
                'error' => 'Film introuvable'
            ];
        }

        if ($movie->duration <= 0) {
            return [
                'valid' => false, 
                'error' => 'Durée du film invalide'
            ];
        }

        $hasConflict = $this->screeningRepository->hasOverlap(
            $roomId,
            $startTime,
            $movie->duration,
            $excludeId
        );

        if ($hasConflict) {
            return [
                'valid' => false,
                'error' => 'Conflit d\'horaire : une autre séance occupe déjà cette salle à cet horaire'
            ];
        }

        return ['valid' => true, 'error' => null];
    }

    public function createScreening(int $movieId, int $roomId, string $startTime): array
    {
        $validation = $this->canCreateScreening($roomId, $movieId, $startTime);

        if (!$validation['valid']) {
            return [
                'success' => false,
                'id' => null,
                'error' => $validation['error']
            ];
        }

        $screening = new Screening();
        $screening->movie_id = $movieId;
        $screening->room_id = $roomId;
        $screening->start_time = $startTime;

        try {
            $id = $this->screeningRepository->create($screening);
            
            return [
                'success' => true,
                'id' => $id,
                'error' => null
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'id' => null,
                'error' => 'Erreur lors de la création : ' . $e->getMessage()
            ];
        }
    }

    public function updateScreening(int $id, int $movieId, int $roomId, string $startTime): array
    {
        $validation = $this->canCreateScreening($roomId, $movieId, $startTime, $id);

        if (!$validation['valid']) {
            return [
                'success' => false,
                'error' => $validation['error']
            ];
        }

        $screening = new Screening();
        $screening->movie_id = $movieId;
        $screening->room_id = $roomId;
        $screening->start_time = $startTime;

        try {
            $success = $this->screeningRepository->update($id, $screening);
            
            if (!$success) {
                return [
                    'success' => false,
                    'error' => 'Séance introuvable ou aucune modification effectuée'
                ];
            }

            return [
                'success' => true,
                'error' => null
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => 'Erreur lors de la mise à jour : ' . $e->getMessage()
            ];
        }
    }

    public function calculateEndTime(string $startTime, int $duration): string
    {
        $start = new DateTime($startTime);
        $start->add(new DateInterval('PT' . $duration . 'M'));
        return $start->format('Y-m-d H:i:s');
    }

    public function getRoomAvailability(int $roomId, string $date): array
    {
        $screenings = $this->screeningRepository->getByRoom($roomId);
        
        $occupiedSlots = [];
        
        foreach ($screenings as $screening) {
            $screeningDate = date('Y-m-d', strtotime($screening->start_time));
            
            if ($screeningDate === $date) {
                $endTime = $this->calculateEndTime(
                    $screening->start_time, 
                    $screening->movie_duration
                );
                
                $occupiedSlots[] = [
                    'start' => $screening->start_time,
                    'end' => $endTime,
                    'movie_title' => $screening->movie_title
                ];
            }
        }
        
        return $occupiedSlots;
    }
}