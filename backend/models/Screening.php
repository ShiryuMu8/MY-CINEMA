<?php

//Structure séance (propriétés)
class Screening
{
    public ?int $id = null;
    public int $movie_id;
    public int $room_id;
    public string $start_time;
    public ?string $created_at = null;
    
    // Propriétés additionnelles (non stockées en DB)
    public ?string $movie_title = null;
    public ?int $movie_duration = null;
    public ?string $room_name = null;
    public ?string $room_type = null;
}