<?php

//Structure salle (propriétés)
class Room
{
    public ?int $id = null;
    public string $name;
    public int $capacity;
    public ?string $type = null;
    public bool $active = true;
    public ?string $created_at = null;
    public ?string $updated_at = null;
}