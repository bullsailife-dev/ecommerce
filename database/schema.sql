CREATE DATABASE IF NOT EXISTS ecommerce_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce_portal;

CREATE TABLE IF NOT EXISTS settings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `key` VARCHAR(120) NOT NULL UNIQUE,
  `value` TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO settings (`key`, `value`) VALUES
('admin_theme_mode', 'dark'),
('store_theme_mode', 'light'),
('store_primary_color', '#6366f1'),
('store_accent_color', '#22d3ee')
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
