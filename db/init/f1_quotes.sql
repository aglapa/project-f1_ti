SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS f1_quotes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cytat VARCHAR(100) NOT NULL,
    osoba VARCHAR(60) NOT NULL,
    podpowiedz VARCHAR(150) NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO f1_quotes (id, cytat, osoba, podpowiedz) VALUES
(1, 'If you no longer go for a gap that exists, you’re no longer a racing driver.', 'Ayrton Senna', '1990 Japanese Grand Prix'),
(2, 'Just leave me alone, I know what to do.', 'Kimi Raikkonen', '2012 Abu Dhabi Grand Prix'),
(3, 'Engine feels good, much slower than before.', 'Fernando Alonso', '2017 Spanish Grand Prix'),
(4, 'No Michael, no no, that was so not right!', 'Toto Wolff', '2021 Abu Dhabi Grand Prix'),
(5, 'I am stupid, I am stupid.', 'Charles Leclerc', '2019 Azerbaijan Grand Prix'),
(6, 'I was having a shit', 'Kimi Raikkonen', '2006 Brazilian Grand Prix'),
(7, 'To whom it may concern: Fuck you', 'Valtteri Bottas', '2020 Russian Grand Prix');