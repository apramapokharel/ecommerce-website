USE HeavenDB;

-- Admin accounts table
CREATE TABLE IF NOT EXISTS admins (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    is_main    TINYINT(1)   DEFAULT 0,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

-- Insert main admin (password: admin123)
-- Run heaven/admin/generate_admin.php once to insert with correct bcrypt hash
-- INSERT IGNORE INTO admins (username, email, password, is_main)
-- VALUES ('admin', 'admin@heaven.com', '<bcrypt_hash>', 1);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      INT UNSIGNED,
    customer     VARCHAR(100) NOT NULL DEFAULT 'Guest',
    total        DECIMAL(10,2) NOT NULL,
    status       ENUM('pending','completed','cancelled') DEFAULT 'completed',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id   INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    name       VARCHAR(100) NOT NULL,
    price      DECIMAL(10,2) NOT NULL,
    qty        INT UNSIGNED NOT NULL DEFAULT 1,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Sample orders for demo
INSERT INTO orders (customer, total, status, created_at) VALUES
('Alice M.',  25500.00, 'completed', '2025-01-05 10:00:00'),
('Bob K.',    33000.00, 'completed', '2025-01-12 14:30:00'),
('Carol S.',  22200.00, 'completed', '2025-02-03 09:15:00'),
('David L.',  18200.00, 'completed', '2025-02-18 16:45:00'),
('Eve T.',    56600.00, 'completed', '2025-03-07 11:20:00'),
('Frank N.',  13200.00, 'cancelled', '2025-03-15 13:00:00'),
('Grace P.',  37100.00, 'completed', '2025-03-22 10:30:00'),
('Henry W.',  10100.00, 'completed', '2025-04-01 08:00:00'),
('Iris B.',   25500.00, 'completed', '2025-04-10 15:00:00'),
('Jack R.',   55200.00, 'completed', '2025-04-20 12:00:00');

INSERT INTO order_items (order_id, product_id, name, price, qty) VALUES
(1,  1, 'Luna Tote',        25500.00, 1),
(2,  2, 'Celeste Shoulder', 33000.00, 1),
(3,  3, 'Nova Crossbody',   22200.00, 1),
(4,  4, 'Aria Mini',        18200.00, 1),
(5,  5, 'Soleil Bucket',    28300.00, 1),
(5,  6, 'Dusk Clutch',      13200.00, 2),
(6,  6, 'Dusk Clutch',      13200.00, 1),
(7,  7, 'Ember Hobo',       37100.00, 1),
(8,  8, 'Zara Wristlet',    10100.00, 1),
(9,  1, 'Luna Tote',        25500.00, 1),
(10, 2, 'Celeste Shoulder', 33000.00, 1),
(10, 3, 'Nova Crossbody',   22200.00, 1);
