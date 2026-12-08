-- База для API лаунчера (TiDB Cloud / любая MySQL). Выполнить один раз в SQL Editor.

CREATE TABLE IF NOT EXISTS `launcher_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `login` varchar(24) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `reg_ip` varchar(45) NOT NULL DEFAULT '',
  `fail_count` int(11) NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `last_login` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `login` (`login`),
  KEY `reg_ip` (`reg_ip`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `launcher_tokens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token_hash` (`token_hash`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- все зарезервированные ники персонажей (пол и скин из создания персонажа)
CREATE TABLE IF NOT EXISTS `launcher_nicks` (
  `nick` varchar(24) NOT NULL,
  `sex` int(11) NOT NULL DEFAULT 0,
  `skin` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`nick`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- какой ник принадлежит какому аккаунту лаунчера
CREATE TABLE IF NOT EXISTS `launcher_characters` (
  `user_id` int(11) NOT NULL,
  `server_id` int(11) NOT NULL,
  `nick` varchar(24) NOT NULL,
  PRIMARY KEY (`user_id`,`server_id`),
  UNIQUE KEY `nick` (`nick`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
