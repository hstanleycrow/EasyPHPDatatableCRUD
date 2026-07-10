-- Minimal schema + seed data for the bundled example.
-- The columns here match examples/Definitions/User.php.
--
--   mysql -u root -p your_database < examples/schema.sql

CREATE TABLE IF NOT EXISTS `users` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(255) NOT NULL,
    `username`   VARCHAR(255) NOT NULL,
    `active`     ENUM('S', 'N') NOT NULL DEFAULT 'S',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

INSERT INTO `users` (`name`, `username`, `active`) VALUES
    ('Pedrito Perez',    'pedrito.perez',   'S'),
    ('Harold Rivas',     'harold',          'S'),
    ('Gunner Huels',     'deckow.annabell', 'S'),
    ('Brady Hermann II', 'eino.nikolaus',   'N');
