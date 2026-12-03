-- Выполнить один раз в phpMyAdmin: база recipebook -> вкладка SQL.
-- Старые пользователи сохранятся, для них номер телефона останется NULL.
ALTER TABLE users ADD COLUMN phone VARCHAR(30) NULL AFTER email;
