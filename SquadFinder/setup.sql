CREATE DATABASE IF NOT EXISTS gaming_squad_finder CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gaming_squad_finder;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(30) NOT NULL,
    email VARCHAR(254) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    favorite_game VARCHAR(80) DEFAULT NULL,
    platform ENUM('PC','PlayStation','Xbox','Switch') NOT NULL DEFAULT 'PC',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS games (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(80) NOT NULL,
    genre VARCHAR(80) NOT NULL DEFAULT 'Multiplayer',
    PRIMARY KEY (id),
    UNIQUE KEY uq_games_title (title)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sessions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    game VARCHAR(80) NOT NULL,
    platform ENUM('PC','PlayStation','Xbox','Switch') NOT NULL,
    skill ENUM('Beginner','Intermediate','Advanced','Any') NOT NULL DEFAULT 'Any',
    details VARCHAR(1000) DEFAULT NULL,
    host_user_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_sessions_game_created (game, created_at),
    CONSTRAINT fk_sessions_host FOREIGN KEY (host_user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS session_members (
    session_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    joined_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (session_id, user_id),
    CONSTRAINT fk_members_session FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE,
    CONSTRAINT fk_members_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO games (title, genre) VALUES
('Call of Duty', 'First-person shooter'),
('Fortnite', 'Battle Royale'),
('League of Legends', 'MOBA'),
('Minecraft', 'Sandbox'),
('Overwatch 2', 'Hero shooter'),
('Rocket League', 'Sports'),
('Valorant', 'Tactical shooter');
