-- Roles Table
CREATE TABLE roles
(
    id   INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(20) UNIQUE NOT NULL
);

INSERT INTO roles (name)
VALUES ('Admin'),
       ('Agent');

-- Users Table
CREATE TABLE users
(
    id         INT PRIMARY KEY AUTO_INCREMENT,
    username   VARCHAR(50) UNIQUE NOT NULL,
    name       VARCHAR(255)       NOT NULL,
    password   VARCHAR(255)       NOT NULL,
    role_id    INT                NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles (id)
);

-- Visitors Table
CREATE TABLE visitors
(
    id         INT PRIMARY KEY AUTO_INCREMENT,
    email      VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Properties Table
CREATE TABLE properties
(
    id          INT PRIMARY KEY AUTO_INCREMENT,
    title       VARCHAR(255) NOT NULL,
    description TEXT,
    price       DECIMAL(12, 2),
    bedrooms    INT,
    bathrooms   INT,
    area        INT,
    status      ENUM ('draft', 'published') DEFAULT 'draft',
    user_id     INT          NOT NULL,
    created_at  TIMESTAMP                   DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users (id)
);

-- Comments Table
CREATE TABLE comments
(
    id                INT PRIMARY KEY AUTO_INCREMENT,
    property_id       INT  NOT NULL,
    visitor_id        INT  NOT NULL,
    content           TEXT NOT NULL,
    parent_comment_id INT       DEFAULT NULL,
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties (id),
    FOREIGN KEY (visitor_id) REFERENCES visitors (id),
    FOREIGN KEY (parent_comment_id) REFERENCES comments (id)
);

-- View: Active Properties
CREATE OR REPLACE VIEW active_properties AS
SELECT p.*,
       (SELECT image_path
        FROM property_images
        WHERE property_id = p.id
          AND is_primary = 1
        ORDER BY created_at
        LIMIT 1) AS first_image
FROM properties p
WHERE p.status = 'published'
order by p.created_at desc;

-- Function: Comment Count
DELIMITER
$$
CREATE FUNCTION get_comment_count(property_id INT) RETURNS INT
    DETERMINISTIC
BEGIN
    DECLARE
        comment_count INT;
    SELECT COUNT(*)
    INTO comment_count
    FROM comments c
    WHERE c.property_id = property_id;
    RETURN comment_count;
END$$
DELIMITER ;

-- Stored procedure to check if a username exists
DELIMITER $$
CREATE PROCEDURE CheckUsernameExists(IN p_username VARCHAR(50))
BEGIN
    SELECT COUNT(*) AS user_count
    FROM users
    WHERE username = p_username;
END $$
DELIMITER ;