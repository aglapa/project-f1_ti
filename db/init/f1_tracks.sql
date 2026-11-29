SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS f1_tracks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nazwa VARCHAR(100) NOT NULL,
    kraj VARCHAR(60) NOT NULL,
    obraz VARCHAR(150) NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO f1_tracks (id, nazwa, kraj, obraz) VALUES
(1, 'Tor Albert Park', 'Australia', '/images/tracks/tor_albert_park.png'),
(2, 'Międzynarodowy Tor w Szanghaju', 'Chiny', '/images/tracks/miedzynarodowy_tor_w_szanghaju.png'),
(3, 'Tor Suzuka', 'Japonia', '/images/tracks/tor_suzuka.png'),
(4, 'Międzynarodowy Tor Bahrajnu', 'Bahrajn', '/images/tracks/miedzynarodowy_tor_bahrajnu.png'),
(5, 'Tor Jeddah Corniche', 'Arabia Saudyjska', '/images/tracks/tor_jeddah_corniche.png'),
(6, 'Autodrom Miami', 'Stany Zjednoczone', '/images/tracks/autodrom_miami.png'),
(7, 'Tor Gilles''a Villeneuve''a', 'Kanada', '/images/tracks/tor_gillesa_villeneuvea.png'),
(8, 'Tor uliczny w Monako', 'Monako', '/images/tracks/tor_uliczny_w_monako.png'),
(9, 'Tor Barcelona-Catalunya', 'Hiszpania', '/images/tracks/tor_barcelona_catalunya.png'),
(10, 'Red Bull Ring', 'Austria', '/images/tracks/red_bull_ring.png'),
(11, 'Tor Silverstone', 'Wielka Brytania', '/images/tracks/tor_silverstone.png'),
(12, 'Tor Spa-Francorchamps', 'Belgia', '/images/tracks/tor_spa_francorchamps.png'),
(13, 'Hungaroring', 'Węgry', '/images/tracks/hungaroring.png'),
(14, 'Tor Zandvoort', 'Holandia', '/images/tracks/tor_zandvoort.png'),
(15, 'Tor Monza', 'Włochy', '/images/tracks/tor_monza.png'),
(16, 'Madring', 'Hiszpania', '/images/tracks/madring.png'),
(17, 'Tor uliczny w Baku', 'Azerbejdżan', '/images/tracks/tor_uliczny_w_baku.png'),
(18, 'Tor uliczny Marina Bay', 'Singapur', '/images/tracks/tor_uliczny_marina_bay.png'),
(19, 'Circuit of the Americas', 'Stany Zjednoczone', '/images/tracks/circuit_of_the_americas.png'),
(20, 'Autodrom Hermanos Rodríguez', 'Meksyk', '/images/tracks/autodrom_hermanos_rodriguez.png'),
(21, 'Tor Interlagos', 'Brazylia', '/images/tracks/tor_interlagos.png'),
(22, 'Tor uliczny w Las Vegas', 'Stany Zjednoczone', '/images/tracks/tor_uliczny_w_las_vegas.png'),
(23, 'Międzynarodowy Tor Lusail', 'Katar', '/images/tracks/miedzynarodowy_tor_lusail.png'),
(24, 'Tor Yas Marina', 'Zjednoczone Emiraty Arabskie', '/images/tracks/tor_yas_marina.png');