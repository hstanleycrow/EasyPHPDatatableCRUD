-- Minimal schema + seed data for the bundled example.
-- The columns here match examples/Definitions/User.php, including the
-- `users` -> `user_status` relation shown by the join.
--
--   mysql -u root -p your_database < examples/schema.sql

CREATE TABLE IF NOT EXISTS `user_status` (
    `id`   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

INSERT INTO `user_status` (`id`, `name`) VALUES
    (1, 'Active'),
    (2, 'Inactive');

CREATE TABLE IF NOT EXISTS `users` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`           VARCHAR(255) NOT NULL,
    `username`       VARCHAR(255) NOT NULL,
    `active`         ENUM('S', 'N') NOT NULL DEFAULT 'S',
    `user_status_id` BIGINT UNSIGNED NOT NULL,
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_users_user_status`
        FOREIGN KEY (`user_status_id`) REFERENCES `user_status` (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

INSERT INTO `users` (`name`, `username`, `active`, `user_status_id`) VALUES
    ('Pedrito Perez',    'pedrito.perez',   'S', 1),
    ('Harold Rivas',     'harold',          'S', 1),
    ('Gunner Huels',     'deckow.annabell', 'S', 2),
    ('Brady Hermann II', 'eino.nikolaus',   'N', 1);
