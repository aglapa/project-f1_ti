SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS f1_tracks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nazwa VARCHAR(100) NOT NULL,
    kraj VARCHAR(60) NOT NULL,
    obraz VARCHAR(150) NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO f1_tracks (id, nazwa, kraj, obraz) VALUES
(1, 'Tor Albert Park', 'Australia', '/images/tracks/Canada_carborn.png'),
(2, 'Międzynarodowy Tor w Szanghaju', 'Chiny', '/images/tracks/China_carborn.png'),
(3, 'Tor Suzuka', 'Japonia', '/images/tracks/Japan_carborn.png'),
(4, 'Międzynarodowy Tor Bahrajnu', 'Bahrajn', '/images/tracks/Bahrain_carborn.png'),
(5, 'Tor Jeddah Corniche', 'Arabia Saudyjska', '/images/tracks/Saudi_Arabia_carborn.png'),
(6, 'Autodrom Miami', 'Stany Zjednoczone', '/images/tracks/Miami_carborn.png'),
(7, 'Tor Gilles''a Villeneuve''a', 'Kanada', '/images/tracks/Canada_carborn.png'),
(8, 'Tor uliczny w Monako', 'Monako', '/images/tracks/Monaco_carborn.png'),
(9, 'Tor Barcelona-Catalunya', 'Hiszpania', '/images/tracks/Spain_carborn.png'),
(10, 'Red Bull Ring', 'Austria', '/images/tracks/Austria_carborn.png'),
(11, 'Tor Silverstone', 'Wielka Brytania', '/images/tracks/United_Kingdom_carborn.png'),
(12, 'Tor Spa-Francorchamps', 'Belgia', '/images/tracks/Belgium_carborn.png'),
(13, 'Hungaroring', 'Węgry', '/images/tracks/Hungary_carborn.png'),
(14, 'Tor Zandvoort', 'Holandia', '/images/tracks/Netherlands_carborn.png'),
(15, 'Tor Monza', 'Włochy', '/images/tracks/Italy_carborn.png'),
(16, 'Madring', 'Hiszpania', '/images/tracks/Circuito-IFEMA-Madrid.svg'),
(17, 'Tor uliczny w Baku', 'Azerbejdżan', '/images/tracks/Azerbaijan_carborn.png'),
(18, 'Tor uliczny Marina Bay', 'Singapur', '/images/tracks/Singapore_carborn.png'),
(19, 'Circuit of the Americas', 'Stany Zjednoczone', '/images/tracks/United_States_carborn.png'),
(20, 'Autodrom Hermanos Rodríguez', 'Meksyk', '/images/tracks/Mexico_carborn.png'),
(21, 'Tor Interlagos', 'Brazylia', '/images/tracks/Brazil_carborn.png'),
(22, 'Tor uliczny w Las Vegas', 'Stany Zjednoczone', '/images/tracks/Las_Vegas_carborn.png'),
(23, 'Międzynarodowy Tor Lusail', 'Katar', '/images/tracks/Qatar_carborn.png'),
(24, 'Tor Yas Marina', 'Zjednoczone Emiraty Arabskie', '/images/tracks/Abu_Dhabi_carborn.png');