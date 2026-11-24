-- ForgeGallery — base de demonstration
CREATE DATABASE IF NOT EXISTS carthage_gallery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE carthage_gallery;

CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(64) UNIQUE NOT NULL,
  password_hash VARCHAR(64) NOT NULL,
  role VARCHAR(32) NOT NULL
);

CREATE TABLE images (
  id INT PRIMARY KEY AUTO_INCREMENT,
  owner VARCHAR(64) NOT NULL,
  filename VARCHAR(255) NOT NULL,
  alt TEXT,
  visibility VARCHAR(16) DEFAULT 'public',
  uploaded_at VARCHAR(32)
);

INSERT INTO users (username, password_hash, role) VALUES
('admin', MD5('F0rg3!Adm1n#2026'), 'admin'),
('guest', MD5('guest2026'),        'user');

INSERT INTO images (owner, filename, alt, visibility, uploaded_at) VALUES
('admin', 'logo-carthage.png', 'Logo officiel 2026', 'public', '2026-01-12 09:00'),
('guest', 'banniere-demo.png', 'Banniere de demonstration', 'public', '2026-02-02 10:30'),
('admin', 'pense-bete-filtre.png',
 'Pense-bete (equipe design) : le filtre d''upload blacklist php, php3, php4, php5, pht, phar, phps — .phtml n''est PAS filtre (TODO urgent, cf. ticket FG-58)',
 'private', '2026-03-15 14:45');
