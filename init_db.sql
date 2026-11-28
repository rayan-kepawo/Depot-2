CREATE TABLE IF NOT EXISTS destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS offres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    destination_id INT NOT NULL,
    classe VARCHAR(50) NOT NULL DEFAULT 'classique',
    nom VARCHAR(255) NOT NULL,
    prix_normal DECIMAL(10,2) NOT NULL,
    prix_offre DECIMAL(10,2) NOT NULL,
    description TEXT,
    FOREIGN KEY (destination_id) REFERENCES destinations(id)
);

CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    nom VARCHAR(100) NULL,
    prenom VARCHAR(100) NULL,
    destination_id INT NOT NULL,
    classe VARCHAR(50) NOT NULL,
    date_depart DATE NOT NULL,
    passagers INT NOT NULL DEFAULT 1,
    date_reservation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (destination_id) REFERENCES destinations(id)
);

-- Insert essential destinations
INSERT IGNORE INTO destinations (code, nom) VALUES 
('bangangte', 'Bangangté'),
('douala', 'Douala'),
('bafoussam', 'Bafoussam'),
('dschang', 'Dschang'),
('mbouda', 'Mbouda');

-- Insert the offers mentioned in the php code
INSERT INTO offres (destination_id, classe, nom, prix_normal, prix_offre, description) 
SELECT id, 'vip', 'Yaoundé - Douala (VIP)', 10000, 8000, 'Voyagez avec le maximum de confort : wifi à bord, sièges inclinables, collations.' 
FROM destinations WHERE code = 'douala'
AND NOT EXISTS (SELECT 1 FROM offres WHERE classe='vip' AND destination_id=(SELECT id FROM destinations WHERE code='douala'));

INSERT INTO offres (destination_id, classe, nom, prix_normal, prix_offre, description) 
SELECT id, 'classique', 'Yaoundé - Bafoussam (Aller-Retour)', 12000, 11000, 'Réservez votre aller-retour en classe classique et économisez sur votre trajet.' 
FROM destinations WHERE code = 'bafoussam'
AND NOT EXISTS (SELECT 1 FROM offres WHERE classe='classique' AND destination_id=(SELECT id FROM destinations WHERE code='bafoussam'));

INSERT INTO offres (destination_id, classe, nom, prix_normal, prix_offre, description) 
SELECT id, 'classique', 'Yaoundé - Dschang (Étudiant)', 5000, 4500, 'Tarif préférentiel pour les étudiants sur présentation de la carte étudiante valide.' 
FROM destinations WHERE code = 'dschang'
AND NOT EXISTS (SELECT 1 FROM offres WHERE classe='classique' AND destination_id=(SELECT id FROM destinations WHERE code='dschang'));
