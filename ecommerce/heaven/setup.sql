CREATE DATABASE IF NOT EXISTS HeavenDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE HeavenDB;

CREATE TABLE IF NOT EXISTS users (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)   NOT NULL,
    category    VARCHAR(50)    NOT NULL,
    price       DECIMAL(10,2)  NOT NULL,
    description TEXT,
    image       VARCHAR(255),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, category, price, description, image) VALUES
('Luna Tote',       'Tote Bags',     2550.00, 'A spacious everyday tote in full-grain leather.',          'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=500&q=80'),
('Celeste Shoulder','Shoulder Bags', 3300.00, 'Elegant shoulder bag with adjustable strap.',              'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=500&q=80'),
('Nova Crossbody',  'Crossbody',     2220.00, 'Compact crossbody perfect for day to night.',              'https://images.unsplash.com/photo-1566150905458-1bf1fc113f0d?w=500&q=80'),
('Aria Mini',       'Crossbody',     1820.00, 'Mini bag with a big personality.',                         'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=500&q=80'),
('Soleil Bucket',   'Tote Bags',     2830.00, 'Relaxed bucket silhouette in soft pebbled leather.',       'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=500&q=80'),
('Dusk Clutch',     'Accessories',   1320.00, 'Sleek clutch for evenings out.',                           'https://images.unsplash.com/photo-1601924994987-69e26d50dc26?w=500&q=80'),
('Ember Hobo',      'Shoulder Bags', 3710.00, 'Slouchy hobo with a vintage-inspired finish.',             'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=500&q=80'),
('Zara Wristlet',   'Accessories',   1010.00, 'Compact wristlet that fits all your essentials.',          'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=500&q=80');






