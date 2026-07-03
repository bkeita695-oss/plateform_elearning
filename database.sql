CREATE DATABASE IF NOT EXISTS elearning_bamako CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE elearning_bamako;

-- Table des Utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des Cours
CREATE TABLE IF NOT EXISTS courses (
    id VARCHAR(50) PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    long_description TEXT NOT NULL,
    category VARCHAR(50) NOT NULL,
    category_label VARCHAR(100) NOT NULL,
    instructor VARCHAR(100) NOT NULL,
    instructor_role VARCHAR(150) NOT NULL,
    instructor_avatar VARCHAR(255) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    level VARCHAR(50) NOT NULL,
    price VARCHAR(50) NOT NULL,
    rating DECIMAL(2,1) NOT NULL,
    image_url VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Table des Leçons / Modules
CREATE TABLE IF NOT EXISTS lessons (
    id VARCHAR(50) PRIMARY KEY,
    course_id VARCHAR(50) NOT NULL,
    title VARCHAR(150) NOT NULL,
    duration VARCHAR(10) NOT NULL,
    description TEXT,
    sort_order INT NOT NULL,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des Inscriptions / Suivi de Progression
CREATE TABLE IF NOT EXISTS enrollments (
    user_id INT NOT NULL,
    course_id VARCHAR(50) NOT NULL,
    progress INT DEFAULT 0, -- Pourcentage (ex: 65)
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, course_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Insertion des Cours de Démo
INSERT INTO courses (id, title, description, long_description, category, category_label, instructor, instructor_role, instructor_avatar, duration, level, price, rating, image_url) VALUES
('web-dev', 'Développement Web', 'Apprends HTML, CSS, et JavaScript pour créer tes premiers sites web.', 'Ce cours complet est conçu pour les grands débutants qui souhaitent se lancer dans le monde de la programmation. De la création d''une simple page web jusqu''au déploiement d''un site interactif, nous verrons ensemble toutes les notions clés.', 'web', 'HTML, CSS, JavaScript de A à Z', 'Mamadou Diallo', 'Lead Dev à Bamako Tech', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=200', '8 Semaines', 'Débutant', '25 000 FCFA', 4.8, 'https://images.unsplash.com/photo-1587620962725-abab7fe55159?auto=format&fit=crop&q=80&w=600'),
('graphic-design', 'Design Graphique', 'Maîtrise Photoshop, Figma, et Illustrator pour créer des visuels professionnels.', 'Devenez graphiste professionnel. Apprenez à concevoir des chartes graphiques, des logos percutants, des affiches publicitaires et des prototypes d''applications mobiles.', 'design', 'Photoshop, Figma, Illustrator', 'Fatoumata Traoré', 'UI/UX Designer Senior', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=200', '6 Semaines', 'Débutant', '30 000 FCFA', 4.9, 'https://images.unsplash.com/photo-1626785774573-4b799315345d?auto=format&fit=crop&q=80&w=600'),
('marketing-digital', 'Marketing Digital', 'Apprends les réseaux sociaux, la publicité Facebook Ads, et Google Ads.', 'Boostez le chiffre d''affaires de votre entreprise ou devenez Community Manager. Ce parcours vous enseigne les stratégies de marketing de contenu et la publicité payante.', 'marketing', 'Facebook Ads, Google Ads', 'Ousmane Sidibé', 'Consultant Growth Marketing', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=200', '4 Semaines', 'Débutant', '20 000 FCFA', 4.7, 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=600');

-- Insertion des Leçons de Démo
INSERT INTO lessons (id, course_id, title, duration, description, sort_order) VALUES
('web-1', 'web-dev', '1. Introduction au Web & Fonctionnement d''Internet', '15:24', 'Découvrez comment fonctionnent les serveurs, les navigateurs et le HTTP.', 1),
('web-2', 'web-dev', '2. Structure d''un document HTML5', '22:10', 'Comprendre l''ossature d''un fichier HTML : head, body et les balises.', 2),
('web-3', 'web-dev', '3. Mise en page Moderne avec Flexbox', '28:40', 'La méthode ultime pour aligner vos éléments horizontalement et verticalement.', 3),
('design-1', 'graphic-design', '1. Théorie des Couleurs & Figma de base', '18:30', 'Comprendre la psychologie des couleurs et l''interface Figma.', 1),
('design-2', 'graphic-design', '2. Prise en main d''Adobe Photoshop', '25:40', 'Découverte des calques et des outils de retouche d''image.', 2);