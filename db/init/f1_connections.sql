SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS f1_connections (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kategoria VARCHAR(100) NOT NULL,
    slowo_1 VARCHAR(100) NOT NULL,
    slowo_2 VARCHAR(100) NOT NULL,
    slowo_3 VARCHAR(100) NOT NULL,
    slowo_4 VARCHAR(100) NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO f1_connections (id, kategoria, slowo_1, slowo_2, slowo_3, slowo_4) VALUES
(1, 'Zespoły nazwane od nazwiska założyciela', 'Williams', 'Sauber', 'Haas', 'McLaren'),
(2, 'Tory uliczne w kalendarzu F1', 'Monako', 'Baku', 'Singapur', 'Las Vegas'),
(3, 'Mistrzowie świata z Wielkiej Brytanii', 'Lewis Hamilton', 'Jenson Button', 'Damon Hill', 'Nigel Mansell'),
(4, 'Elementy bolidu odpowiadające za aerodynamikę', 'Dyfuzor', 'Halo', 'Przednie skrzydło', 'Podłoga'),
(5, 'Producenci silników w F1', 'Honda', 'Renault', 'Cosworth', 'BMW'),
(6, 'Słynne zakręty na torach F1', 'Eau Rouge', '130R', 'Parabolica', 'Copse'),
(7, 'Kierowcy, którzy zdobyli tylko jedno zwycięstwo w karierze', 'Pastor Maldonado', 'Pierre Gasly', 'Esteban Ocon', 'Robert Kubica'),
(8, 'Flagi wyścigowe w F1', 'Żółta', 'Czerwona', 'Niebieska', 'Czarna'),
(9, 'Kierowcy z numerem startowym będącym liczbą pierwszą', 'Sebastian Vettel', 'Kimi Raikkonen', 'Sergio Perez', 'Alex Albon'),
(10, 'Nazwy kojarzące się z zwierzętami', 'Red Bull', 'Jaguar', 'Jordan', 'Ferrari'),
(11, 'Kierowcy, którzy jeździli zarówno dla Ferrari, jak i dla McLarena', 'Niki Lauda', 'Alain Prost', 'Fernando Alonso', 'Carlos Sainz'),
(12, 'Tory, których już nie ma w kalendarzu F1', 'Hockenheim', 'Nurburgring', 'Mugello', 'Kyalami');