USE HeavenDB;

CREATE TABLE IF NOT EXISTS product_feedback (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    username   VARCHAR(50)  NOT NULL,
    rating     TINYINT      NOT NULL CHECK (rating BETWEEN 1 AND 5),
    review     TEXT         NOT NULL,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Sample reviews
INSERT INTO product_feedback (product_id, username, rating, review) VALUES
(1, 'alice_m',   5, 'Absolutely love this tote! Great quality leather and very spacious.'),
(1, 'carol_s',   4, 'Beautiful bag, the strap is a little stiff but softens with use.'),
(2, 'eve_t',     5, 'The Celeste is stunning. Got so many compliments on it.'),
(2, 'grace_p',   4, 'Lovely shoulder bag, fits everything I need for work.'),
(3, 'bob_k',     5, 'Bought this for my wife and she loves it. Perfect size.'),
(4, 'iris_b',    3, 'Cute mini bag but smaller than I expected from the photos.'),
(5, 'david_l',   5, 'The Soleil Bucket is my new favourite. Soft leather, great shape.'),
(6, 'frank_n',   4, 'Elegant clutch, perfect for evenings out.');
