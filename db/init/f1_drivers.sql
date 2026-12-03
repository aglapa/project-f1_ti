SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS f1_drivers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    imie_nazwisko VARCHAR(100) NOT NULL,
    gp_udzial INT NOT NULL,
    punkty_kariera INT NOT NULL,
    zwyciestwa INT NOT NULL,
    najwyzsze_miejsce INT NOT NULL,
    podia INT NOT NULL,
    pole_positions INT NOT NULL,
    najwyzsze_miejsce_kwalifikacje INT NOT NULL,
    mistrzostwa INT NOT NULL,
    dnf INT NOT NULL,

) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO f1_drivers (id, imie_nazwisko, gp_udzial, punkty_kariera, zwyciestwa, najwyzsze_miejsce, podia, pole_positions, najwyzsze_miejsce_kwalifikacje, mistrzostwa, dnf) VALUES
(1, 'Max Verstappen', 255, 3760, 75, 1, 140, 51, 1, 4, 37),
(2, 'Lewis Hamilton', 402, 5293, 106, 1, 209, 105, 1, 7, 35),
(3, 'Charles Leclerc', 193, 1928, 9, 1, 56, 27, 1, 0, 26),
(4, 'Lando Norris', 173, 1704, 14, 1, 51, 20, 1, 1, 18),
(5, 'Fernando Alonso', 449, 2400, 32, 1, 106, 22, 1, 2, 97),
(6, 'Kimi Antonelli', 46, 577, 10, 1, 20, 7, 1, 1, 5),
(7, 'George Russell', 174, 1315, 8, 1, 33, 14, 1, 0, 23),
(8, 'Pierre Gasly', 199, 510, 1, 1, 5, 1, 1, 0, 30),
(9, 'Liam Lawson', 57, 135, 0, 5, 0, 0, 3, 0, 8),
(10, 'Oliver Bearman', 49, 71, 0, 4, 0, 0, 6, 0, 9),
(11, 'Nico Hülkenberg', 271, 636, 0, 3, 1, 1, 1, 0, 50),
(12, 'Carlos Sainz', 251, 1347, 4, 1, 29, 6, 1, 0, 46),
(13, 'Alexander Albon', 148, 318, 0, 3, 2, 0, 4, 0, 30),
(14, 'Lance Stroll', 211, 325, 0, 3, 3, 1, 1, 0, 49),
(15, 'Sergio Perez', 303, 1638, 6, 1, 39, 3, 1, 0, 49),
(16, 'Valtteri Bottas', 267, 1797, 10, 1, 67, 20, 1, 0, 40),
(17, 'Gabriel Bortoleto', 45, 34, 0, 6, 0, 0, 7, 0, 8),
(18, 'Oscar Piastri', 90, 981, 9, 1, 30, 6, 1, 0, 8),
(19, 'Arvid Lindblad', 21, 38, 0, 6, 0, 0, 5, 0, 4),
(20, 'Franco Colapinto', 48, 40, 0, 6, 0, 0, 7, 0, 8),
(21, 'Rafael Camara', 3, 0, 0, 16, 0, 0, 11, 0, 0),
(22, 'Isack Hadjar', 42, 177, 0, 3, 4, 0, 3, 0, 5);