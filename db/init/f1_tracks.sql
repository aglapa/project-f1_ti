SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS f1_tracks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nazwa VARCHAR(100) NOT NULL,
    kraj VARCHAR(60) NOT NULL,
    obraz VARCHAR(150) NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO f1_tracks (id, nazwa, kraj, obraz) VALUES
(1, 'Albert Park Circuit', 'Australia', '/images/tracks/Australia_carbon.png'),
(2, 'Shanghai International Circuit', 'Chiny', '/images/tracks/China_carbon.png'),
(3, 'Suzuka Circuit', 'Japonia', '/images/tracks/Japan_carbon.png'),
(4, 'Bahrain International Circuit', 'Bahrajn', '/images/tracks/Bahrain_carbon.png'),
(5, 'Jeddah Corniche Circuit', 'Arabia Saudyjska', '/images/tracks/Saudi_Arabia_carbon.png'),
(6, 'Miami International Autodrome', 'Stany Zjednoczone', '/images/tracks/Miami_carbon.png'),
(7, 'Circuit Gilles Villeneuve', 'Kanada', '/images/tracks/Canada_carbon.png'),
(8, 'Circuit de Monaco', 'Monako', '/images/tracks/Monaco_carbon.png'),
(9, 'Circuit de Barcelona-Catalunya', 'Hiszpania', '/images/tracks/Spain_carbon.png'),
(10, 'Red Bull Ring', 'Austria', '/images/tracks/Austria_carbon.png'),
(11, 'Silverstone Circuit', 'Wielka Brytania', '/images/tracks/Great_Britain_carbon.png'),
(12, 'Circuit de Spa-Francorchamps', 'Belgia', '/images/tracks/Belgium_carbon.png'),
(13, 'Hungaroring', 'Węgry', '/images/tracks/Hungary_carbon.png'),
(14, 'Circuit Zandvoort', 'Holandia', '/images/tracks/Netherlands_carbon.png'),
(15, 'Autodromo Nazionale Monza', 'Włochy', '/images/tracks/Italy_carbon.png'),
(16, 'Madring', 'Hiszpania', '/images/tracks/Circuito-IFEMA-Madrid.svg'),
(17, 'Baku City Circuit', 'Azerbejdżan', '/images/tracks/Azerbaijan_carbon.png'),
(18, 'Marina Bay Street Circuit', 'Singapur', '/images/tracks/Singapore_carbon.png'),
(19, 'Circuit of The Americas', 'Stany Zjednoczone', '/images/tracks/United_States_carbon.png'),
(20, 'Autodrómo Hermanos Rodríguez', 'Meksyk', '/images/tracks/Mexico_carbon.png'),
(21, 'Interlagos', 'Brazylia', '/images/tracks/Brazil_carbon.png'),
(22, 'Las Vegas Strip Circuit', 'Stany Zjednoczone', '/images/tracks/Las_Vegas_carbon.png'),
(23, 'Lusail International Circuit', 'Katar', '/images/tracks/Qatar_carbon.png'),
(24, 'Yas Marina Circuit', 'Zjednoczone Emiraty Arabskie', '/images/tracks/Abu_Dhabi _carbon.png');