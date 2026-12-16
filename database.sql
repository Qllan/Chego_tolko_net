CREATE DATABASE IF NOT EXISTS `banketam_net` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `banketam_net`;

CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `login` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `fio` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `role` VARCHAR(20) NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `venues` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `payment_methods` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `statuses` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `orders` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `venue_id` INT NOT NULL,
  `banquet_date` DATE NOT NULL,
  `payment_method_id` INT NOT NULL,
  `status_id` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`venue_id`) REFERENCES `venues` (`id`),
  FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`),
  FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `reviews` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `order_id` INT NOT NULL UNIQUE,
  `user_id` INT NOT NULL,
  `rating` INT NOT NULL DEFAULT 5,
  `comment` TEXT NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `venues` (`id`, `name`) VALUES
  (1, 'Зал'),
  (2, 'Ресторан'),
  (3, 'Летняя веранда'),
  (4, 'Закрытая веранда');

INSERT INTO `payment_methods` (`id`, `name`) VALUES
  (1, 'Наличными'),
  (2, 'Банковской картой'),
  (3, 'Переводом');

INSERT INTO `statuses` (`id`, `name`) VALUES
  (1, 'Новая'),
  (2, 'Банкет назначен'),
  (3, 'Банкет завершен');

INSERT INTO `users` (`login`, `password`, `fio`, `phone`, `email`, `role`) VALUES
  ('Admin26', 'Demo20', 'Администратор', '+7(900)-000-00-00', 'admin@banketam.net', 'admin'),
  ('user2026', 'user12345', 'Иванов Иван Иванович', '+7(912)-345-67-89', 'ivanov@mail.ru', 'user');

INSERT INTO `orders` (`user_id`, `venue_id`, `banquet_date`, `payment_method_id`, `status_id`) VALUES
  (2, 1, '2027-01-25', 2, 1),
  (2, 3, '2027-02-14', 1, 2),
  (2, 2, '2026-12-20', 3, 3);
