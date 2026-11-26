-- =============================================================
-- Yasmin.lab.rez — резюме-кітаптың деректер қоры (XAMPP / MySQL)
-- phpMyAdmin → «Импорт» (Import) → осы файлды таңдап → «Вперёд/Go»
-- =============================================================

CREATE DATABASE IF NOT EXISTS yasmin_book
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE yasmin_book;

-- 1. «Байланыс» формасынан келген хабарламалар
CREATE TABLE IF NOT EXISTS messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100)  NOT NULL,
  email      VARCHAR(160)  NOT NULL,
  message    TEXT          NOT NULL,
  created_at DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Қосымшадағы «Тапсырмалар» тізімі
CREATE TABLE IF NOT EXISTS tasks (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(200)  NOT NULL,
  done       TINYINT(1)    NOT NULL DEFAULT 0,
  created_at DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Бастапқы мысал деректер
INSERT INTO messages (name, email, message) VALUES
  ('Найзағараева А. А.', 'teacher@kazatu.kz', 'Кітап өте жақсы безендірілген. Деректер қорымен байланыс жұмыс істейді.'),
  ('Тоқтағұл Алина', 'alina@mail.kz', 'Сәлем, Ясмин! Резюме-кітабың керемет шыққан.');

INSERT INTO tasks (title, done) VALUES
  ('ЗЖ №10 JavaScript тапсыру', 1),
  ('XAMPP арқылы деректер қорын қосу', 1),
  ('Курстық жұмысты дайындау', 0);
