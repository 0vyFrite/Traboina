-- Active: 1761055692295@@127.0.0.1@3306@traboina
CREATE DATABASE IF NOT EXISTS Traboina;
USE Traboina;

drop DATABASE Traboina;

CREATE TABLE IF NOT EXISTS traboina_villes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    region VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS traboina_produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    type ENUM('nature','materiel','argent') NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL DEFAULT 0.00
);

CREATE TABLE IF NOT EXISTS traboina_besoins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ville_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL DEFAULT 0,
    FOREIGN KEY (ville_id) REFERENCES traboina_villes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES traboina_produits(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS traboina_dons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    quantite INT NOT NULL DEFAULT 0,
    date_don DATETIME NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES traboina_produits(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS traboina_distributions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    don_id INT NOT NULL,
    ville_id INT NOT NULL,
    quantite_attribuee INT NOT NULL DEFAULT 0,
    date_dispatch DATETIME NOT NULL,
    FOREIGN KEY (don_id) REFERENCES traboina_dons(id) ON DELETE CASCADE,
    FOREIGN KEY (ville_id) REFERENCES traboina_villes(id) ON DELETE CASCADE
);


CREATE VIEW traboina_besoin_detail AS
SELECT 
    b.id,
    b.ville_id,
    b.produit_id,
    b.quantite,
    v.nom AS ville_nom,
    v.region AS ville_region,
    p.nom AS produit_nom,
    p.type AS produit_type
FROM traboina_besoins b
JOIN traboina_villes v ON b.ville_id = v.id
JOIN traboina_produits p ON b.produit_id = p.id
ORDER BY v.nom ASC, p.nom ASC;

CREATE VIEW traboina_besoin_restant AS
SELECT 
    b.id AS besoin_id,
    b.produit_id,
    b.ville_id,
    b.quantite AS besoin_total,
    v.nom AS ville_nom,
    COALESCE(SUM(d.quantite_attribuee), 0) AS deja_distribue,
    (b.quantite - COALESCE(SUM(d.quantite_attribuee), 0)) AS besoin_restant
FROM traboina_besoins b
JOIN traboina_villes v ON b.ville_id = v.id
LEFT JOIN traboina_distributions d ON d.ville_id = b.ville_id 
    AND d.don_id IN (SELECT id FROM traboina_dons WHERE produit_id = b.produit_id)
GROUP BY b.id, b.ville_id, b.quantite, v.nom
HAVING besoin_restant > 0
ORDER BY besoin_restant DESC;

-- Données de test
INSERT INTO traboina_villes (nom, region) VALUES
('Casablanca', 'Casablanca-Settat'),
('Fès', 'Fès-Meknès'),
('Marrakech', 'Marrakech-Safi'),
('Tangier', 'Tanger-Tétouan-Al Hoceima'),
('Agadir', 'Souss-Massa');

INSERT INTO traboina_produits (nom, type, prix_unitaire) VALUES
('Riz', 'nature', 5.50),
('Farine', 'nature', 3.20),
('Huile', 'nature', 8.75),
('Couvertures', 'materiel', 25.00),
('Vêtements', 'materiel', 15.00),
('Allocation d''urgence', 'argent', 100.00);

INSERT INTO traboina_besoins (ville_id, produit_id, quantite) VALUES
(1, 1, 500),
(1, 2, 300),
(1, 4, 50),
(2, 1, 400),
(2, 3, 200),
(3, 1, 600),
(3, 5, 100),
(4, 2, 250),
(4, 4, 75),
(5, 1, 350);

INSERT INTO traboina_dons (produit_id, quantite, date_don) VALUES
(1, 1000, '2024-01-15 10:30:00'),
(2, 500, '2024-01-16 14:45:00'),
(3, 300, '2024-01-17 09:15:00'),
(4, 150, '2024-01-18 16:20:00'),
(5, 200, '2024-01-19 11:00:00');

INSERT INTO traboina_distributions (don_id, ville_id, quantite_attribuee, date_dispatch) VALUES
(1, 1, 500, '2024-01-20 08:00:00'),
(1, 2, 400, '2024-01-20 10:30:00'),
(1, 3, 100, '2024-01-21 09:00:00'),
(2, 1, 300, '2024-01-21 14:00:00'),
(2, 4, 200, '2024-01-22 10:00:00'),
(3, 2, 200, '2024-01-22 15:30:00'),
(4, 1, 50, '2024-01-23 11:00:00'),
(4, 4, 75, '2024-01-23 13:45:00'),
(5, 3, 100, '2024-01-24 09:30:00');