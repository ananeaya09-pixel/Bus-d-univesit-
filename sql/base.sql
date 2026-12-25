-- Base de données : gestion du transport universitaire (UniBus)
-- À importer dans une base VIDE (interclassement utf8mb4_unicode_ci).
SET NAMES utf8mb4;

DROP TABLE IF EXISTS abonnements, lignes, users, etudiants, bus, chauffeurs;

CREATE TABLE chauffeurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(60) NOT NULL,
  prenom VARCHAR(60) NOT NULL,
  telephone VARCHAR(20) NOT NULL,
  num_permis VARCHAR(30) NOT NULL UNIQUE,
  disponible TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bus (
  id INT AUTO_INCREMENT PRIMARY KEY,
  matricule VARCHAR(20) NOT NULL UNIQUE,
  marque VARCHAR(50) NOT NULL,
  capacite INT NOT NULL,
  etat ENUM('Disponible','En panne') NOT NULL DEFAULT 'Disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE etudiants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cne VARCHAR(20) NOT NULL UNIQUE,
  nom VARCHAR(60) NOT NULL,
  prenom VARCHAR(60) NOT NULL,
  filiere VARCHAR(80) NOT NULL,
  telephone VARCHAR(20) NOT NULL,
  email VARCHAR(120)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('admin','etudiant') NOT NULL DEFAULT 'etudiant',
  etudiant_id INT NULL,
  FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lignes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(80) NOT NULL,
  depart VARCHAR(80) NOT NULL,
  arrivee VARCHAR(80) NOT NULL DEFAULT 'Campus universitaire',
  heure_aller TIME NOT NULL,
  heure_retour TIME NOT NULL,
  tarif_mensuel DECIMAL(8,2) NOT NULL,
  bus_id INT NOT NULL,
  chauffeur_id INT NOT NULL,
  FOREIGN KEY (bus_id) REFERENCES bus(id),
  FOREIGN KEY (chauffeur_id) REFERENCES chauffeurs(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE abonnements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  etudiant_id INT NOT NULL,
  ligne_id INT NOT NULL,
  date_debut DATE NOT NULL,
  duree_mois INT NOT NULL,
  date_fin DATE NOT NULL,
  montant DECIMAL(8,2) NOT NULL,
  paye TINYINT(1) NOT NULL DEFAULT 0,
  statut ENUM('Actif','Suspendu','Expiré') NOT NULL DEFAULT 'Actif',
  FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE CASCADE,
  FOREIGN KEY (ligne_id) REFERENCES lignes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== Données de test =====
INSERT INTO chauffeurs (nom,prenom,telephone,num_permis) VALUES
('Alaoui','Youssef','0661112233','P-100234'),
('Benani','Karim','0662223344','P-100567'),
('Idrissi','Hamza','0663334455','P-100890');

INSERT INTO bus (matricule,marque,capacite,etat) VALUES
('12345-A-6','Mercedes Citaro',5,'Disponible'),
('23456-B-6','Volvo 7700',4,'Disponible'),
('34567-D-1','Iveco Crossway',45,'Disponible'),
('45678-H-6','Renault Master',18,'En panne');

INSERT INTO etudiants (cne,nom,prenom,filiere,telephone,email) VALUES
('R130012345','El Fassi','Salma','Informatique','0670000001','salma@etu.ma'),
('R130012346','Berrada','Omar','Informatique','0670000002','omar@etu.ma'),
('R130012347','Tahiri','Imane','Gestion','0670000003',NULL),
('R130012348','Lahlou','Anas','Droit','0670000004','anas@etu.ma'),
('R130012349','Mansouri','Hajar','Économie','0670000005',NULL),
('R130012350','Chraibi','Yassine','Génie civil','0670000006','yassine@etu.ma'),
('R130012351','Naciri','Kenza','Médecine','0670000007',NULL),
('R130012352','Ouazzani','Reda','Informatique','0670000008','reda@etu.ma'),
('R130012353','Bennani','Lina','Gestion','0670000009',NULL),
('R130012354','Skalli','Mehdi','Droit','0670000010','mehdi@etu.ma'),
('R130012355','Zniber','Sara','Économie','0670000011',NULL),
('R130012356','Kettani','Ayoub','Génie civil','0670000012','ayoub@etu.ma');

-- Comptes de test (voir README) : admin@exemple.ma / admin123 ; membre@exemple.ma / membre123
INSERT INTO users (nom,email,mot_de_passe,role,etudiant_id) VALUES
('Administrateur','admin@exemple.ma','$2y$10$3yo5n9ro4ixxILUEytr9fOD.xYlW0QoysaKHpNNTrJiJxF2mdwGda','admin',NULL),
('Salma El Fassi','membre@exemple.ma','$2y$10$1SdP6VogNEPFUPVqgMddL.hmIwx0BqvYxMnidedJk/WVODDQljEbG','etudiant',1);

INSERT INTO lignes (nom,depart,arrivee,heure_aller,heure_retour,tarif_mensuel,bus_id,chauffeur_id) VALUES
('Ligne 1','Centre-ville','Campus universitaire','07:00:00','17:30:00',150.00,1,1),
('Ligne 2','Quartier Hay Hassani','Campus universitaire','07:15:00','17:45:00',180.00,2,2),
('Ligne 3','Gare routière','Campus universitaire','07:30:00','18:00:00',120.00,3,3);

-- 12 abonnements (Ligne 2 est complète : 4 actifs pour 4 places)
INSERT INTO abonnements (etudiant_id,ligne_id,date_debut,duree_mois,date_fin,montant,paye,statut) VALUES
(1,1,'2026-10-01',9,'2027-07-01',1350.00,1,'Actif'),
(2,1,'2026-10-01',9,'2027-07-01',1350.00,1,'Actif'),
(3,1,'2026-10-01',9,'2027-07-01',1350.00,0,'Actif'),
(7,1,'2026-10-01',9,'2027-07-01',1350.00,0,'Suspendu'),
(9,1,'2026-09-15',2,'2026-11-15',300.00,1,'Expiré'),
(4,2,'2026-10-01',9,'2027-07-01',1620.00,1,'Actif'),
(5,2,'2026-10-01',9,'2027-07-01',1620.00,1,'Actif'),
(6,2,'2026-10-01',9,'2027-07-01',1620.00,0,'Actif'),
(10,2,'2026-10-01',9,'2027-07-01',1620.00,1,'Actif'),
(11,2,'2026-09-15',2,'2026-11-15',360.00,1,'Expiré'),
(8,3,'2026-10-01',9,'2027-07-01',1080.00,1,'Actif'),
(12,3,'2026-10-01',9,'2027-07-01',1080.00,0,'Actif');
