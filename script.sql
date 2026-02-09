CREATE DATABASE IF NOT EXISTS mycinema
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE mycinema;

CREATE TABLE movies (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    duration INT NOT NULL,
    release_year INT NOT NULL,
    genre VARCHAR(100),
    director VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    capacity INT NOT NULL,
    type VARCHAR(50),
    active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE screenings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    movie_id INT NOT NULL,
    room_id INT NOT NULL,
    start_time DATETIME NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_screening_movie
        FOREIGN KEY (movie_id) REFERENCES movies(id)
        ON DELETE RESTRICT,
    CONSTRAINT fk_screening_room
        FOREIGN KEY (room_id) REFERENCES rooms(id)
        ON DELETE RESTRICT
);

CREATE INDEX idx_screening_movie ON screenings(movie_id);
CREATE INDEX idx_screening_room ON screenings(room_id);
CREATE INDEX idx_screening_time ON screenings(start_time);
CREATE INDEX idx_room_active ON rooms(active);

-- TEST

INSERT INTO movies (title, description, duration, release_year, genre, director) VALUES
('Chainsaw Man : Reze Arc', 'Denji rencontre Reze, une mystérieuse fille qui cache un terrible secret.', 120, 2025, 'Animation', 'Ryū Nakayama'),
('Demon Slayer : Le Train de l''Infini', 'Tanjiro et ses amis affrontent un démon puissant à bord d''un train mystérieux.', 117, 2020, 'Animation', 'Haruo Sotozaki'),
('Avatar', 'Un marine paraplégique est envoyé sur Pandora où il devient un Na''vi.', 162, 2009, 'Science-Fiction', 'James Cameron'),
('Le Château Ambulant', 'Sophie, transformée en vieille femme, trouve refuge dans le château magique de Hauru.', 119, 2004, 'Animation', 'Hayao Miyazaki'),
('Hunger Games', 'Katniss se porte volontaire pour participer à un jeu télévisé mortel.', 142, 2012, 'Action', 'Gary Ross'),
('Your Name', 'Deux adolescents découvrent qu''ils échangent leurs corps à travers leurs rêves.', 106, 2016, 'Animation', 'Makoto Shinkai'),
('Princesse Mononoké', 'Un jeune guerrier se retrouve au cœur d''un conflit entre les dieux de la forêt et les humains.', 134, 1997, 'Animation', 'Hayao Miyazaki'),
('Le Voyage de Chihiro', 'Une fillette doit travailler dans un monde de esprits pour sauver ses parents.', 125, 2001, 'Animation', 'Hayao Miyazaki'),
('Akira', 'Dans un Tokyo post-apocalyptique, un adolescent développe des pouvoirs psychiques terrifiants.', 124, 1988, 'Animation', 'Katsuhiro Otomo'),
('Ghost in the Shell', 'Une cyborg policière traque un hacker mystérieux dans un futur cyberpunk.', 83, 1995, 'Animation', 'Mamoru Oshii'),
('Demon Slayer : Le Village des Forgerons', 'Tanjiro se rend au village secret des forgerons pour faire réparer son épée.', 110, 2023, 'Animation', 'Haruo Sotozaki'),
('Jujutsu Kaisen 0', 'Yuta Okkotsu apprend à contrôler le fléau qui le hante à l''école de sorcellerie.', 105, 2021, 'Animation', 'Sunghoo Park'),
('One Piece Film : Red', 'L''équipage du Chapeau de Paille assiste au concert d''Uta, la fille de Shanks.', 115, 2022, 'Animation', 'Gorō Taniguchi'),
('Dragon Ball Super : Broly', 'Goku et Vegeta affrontent Broly, un Saiyan à la puissance légendaire.', 100, 2018, 'Animation', 'Tatsuya Nagamine'),
('Mon Voisin Totoro', 'Deux sœurs découvrent des créatures magiques dans la campagne japonaise.', 86, 1988, 'Animation', 'Hayao Miyazaki'),
('Ponyo sur la Falaise', 'Un petit garçon se lie d''amitié avec un poisson rouge magique qui veut devenir humaine.', 101, 2008, 'Animation', 'Hayao Miyazaki'),
('Le Vent se Lève', 'La vie de Jiro Horikoshi, concepteur des avions de chasse japonais.', 126, 2013, 'Animation', 'Hayao Miyazaki'),
('Nausicaä de la Vallée du Vent', 'Une princesse tente de protéger son peuple dans un monde post-apocalyptique.', 117, 1984, 'Animation', 'Hayao Miyazaki'),
('Porco Rosso', 'Un pilote italien transformé en cochon devient chasseur de pirates.', 94, 1992, 'Animation', 'Hayao Miyazaki'),
('Kiki la Petite Sorcière', 'Une jeune sorcière s''installe dans une nouvelle ville pour son année d''apprentissage.', 103, 1989, 'Animation', 'Hayao Miyazaki'),
('Le Conte de la Princesse Kaguya', 'Un couple de paysans découvre une minuscule princesse dans une pousse de bambou.', 137, 2013, 'Animation', 'Isao Takahata'),
('Le Tombeau des Lucioles', 'Deux orphelins tentent de survivre au Japon à la fin de la Seconde Guerre mondiale.', 89, 1988, 'Animation', 'Isao Takahata'),
('Weathering with You', 'Un lycéen rencontre une fille capable de contrôler la météo à Tokyo.', 112, 2019, 'Animation', 'Makoto Shinkai'),
('Suzume', 'Une adolescente doit fermer des portes mystérieuses qui libèrent des catastrophes.', 122, 2022, 'Animation', 'Makoto Shinkai'),
('Les Enfants Loups', 'Une femme élève seule ses deux enfants mi-humains mi-loups.', 117, 2012, 'Animation', 'Mamoru Hosoda'),
('Summer Wars', 'Un lycéen doit sauver le monde virtuel d''une intelligence artificielle.', 114, 2009, 'Animation', 'Mamoru Hosoda'),
('Belle', 'Une lycéenne timide devient une chanteuse célèbre dans un monde virtuel.', 121, 2021, 'Animation', 'Mamoru Hosoda'),
('Perfect Blue', 'Une idole pop sombre dans la paranoïa après avoir changé de carrière.', 81, 1997, 'Animation', 'Satoshi Kon'),
('Paprika', 'Une thérapeute utilise un appareil pour entrer dans les rêves de ses patients.', 90, 2006, 'Animation', 'Satoshi Kon'),
('Sword Art Online : Progressive', 'Kirito et Asuna combattent pour survivre dans un jeu vidéo mortel.', 97, 2021, 'Animation', 'Ayako Kōno');

INSERT INTO rooms (name, capacity, type) VALUES
('Salle 1', 150, 'Standard'),
('Salle 2', 100, 'Standard'),
('Salle 3', 200, 'IMAX'),
('Salle 4', 80, '3D'),
('Salle 5', 120, 'Dolby Atmos');

INSERT INTO screenings (movie_id, room_id, start_time) VALUES
(1, 1, '2025-02-01 14:00:00'),
(1, 3, '2025-02-01 20:30:00'),
(2, 2, '2025-02-01 17:00:00'),
(3, 1, '2025-02-01 20:00:00'),
(4, 4, '2025-02-02 15:00:00'),
(5, 3, '2025-02-02 21:00:00');