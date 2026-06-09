-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Июн 06 2026 г., 11:05
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `sport_nutrition_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `icon` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`) VALUES
(1, 'Протеины', 'proteins', 'fa-jar'),
(2, 'Аминокислоты и BCAA', 'bcaa', 'fa-dna'),
(3, 'Креатин', 'creatine', 'fa-bolt'),
(4, 'Гейнеры', 'gainers', 'fa-weight-scale'),
(5, 'Витамины и Спец. добавки', 'vitamins', 'fa-pills');

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `created_at`) VALUES
(1, 1, 27300.00, 'completed', '2026-05-01 02:30:40'),
(2, 1, 1800.00, 'completed', '2026-05-01 02:37:35'),
(3, 1, 3800.00, 'pending', '2026-05-01 03:27:26'),
(4, 2, 8200.00, 'pending', '2026-05-13 19:42:31'),
(5, 2, 8200.00, 'pending', '2026-05-24 20:48:20'),
(6, 3, 11400.00, 'pending', '2026-06-05 07:48:50'),
(7, 3, 11400.00, 'pending', '2026-06-05 07:50:34'),
(8, 3, 3800.00, 'pending', '2026-06-05 07:50:39'),
(9, 3, 8200.00, 'pending', '2026-06-05 11:25:55'),
(10, 3, 8200.00, 'pending', '2026-06-05 11:28:12'),
(11, 3, 8200.00, 'completed', '2026-06-05 11:30:35');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price_at_purchase` decimal(10,2) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price_at_purchase`, `price`) VALUES
(1, 1, 17, 1, 3800.00, 0.00),
(2, 1, 16, 1, 8200.00, 0.00),
(3, 1, 13, 1, 7500.00, 0.00),
(4, 1, 3, 1, 7800.00, 0.00),
(5, 2, 12, 1, 1800.00, 0.00),
(6, 3, 17, 1, 3800.00, 0.00),
(7, 4, 16, 1, 8200.00, 0.00),
(8, 5, 16, 1, 8200.00, 0.00),
(9, 7, 17, 3, 0.00, 3800.00),
(10, 8, 17, 1, 0.00, 3800.00),
(11, 9, 16, 1, 0.00, 8200.00),
(12, 10, 16, 1, 0.00, 8200.00),
(13, 11, 16, 1, 0.00, 8200.00);

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `short_desc` text DEFAULT NULL,
  `full_desc` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 10,
  `image_url` varchar(255) DEFAULT NULL,
  `is_hit` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `stock` int(11) DEFAULT 10
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `brand`, `short_desc`, `full_desc`, `price`, `old_price`, `stock_quantity`, `image_url`, `is_hit`, `is_active`, `stock`) VALUES
(1, 1, '100% Whey Gold Standard 2.27кг', 'Optimum Nutrition', 'Изолят сывороточного белка №1 в мире.', 'Изолят сывороточного белка №1 в мире. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 6800.00, 7500.00, 10, 'img/1.jpg', 1, 1, 10),
(2, 1, 'Syntha-6 Isolate 1.8кг', 'BSN', 'Ультра-премиум протеиновая матрица с превосходным вкусом.', 'Ультра-премиум протеиновая матрица с превосходным вкусом. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 5500.00, NULL, 10, 'img/2.jpg', 0, 1, 10),
(3, 1, 'Iso100 Hydrolyzed 2.2кг', 'Dymatize', 'Чистейший гидролизованный изолят для максимального усвоения.', 'Чистейший гидролизованный изолят для максимального усвоения. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 7800.00, 8500.00, 10, 'img/3.jpg', 1, 1, 10),
(4, 1, 'Nitro-Tech Ripped 1.8кг', 'MuscleTech', 'Протеин + формула для сжигания жира.', 'Протеин + формула для сжигания жира. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 6200.00, NULL, 10, 'img/4.jpg', 0, 1, 10),
(5, 2, 'Xtend BCAA 420г', 'Scivation', '7г BCAA, цитруллин малат и электролиты.', '7г BCAA, цитруллин малат и электролиты. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 3200.00, 3800.00, 10, 'img/5.jpg', 1, 1, 10),
(6, 2, 'Essential Amino Energy', 'Optimum Nutrition', 'Аминокислоты с добавлением натурального кофеина.', 'Аминокислоты с добавлением натурального кофеина. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 2100.00, NULL, 10, 'img/6.jpg', 0, 1, 10),
(7, 2, 'BCAA 1000 Caps (400 капсул)', 'Optimum Nutrition', 'Классическое соотношение 2:1:1 в удобной форме.', 'Классическое соотношение 2:1:1 в удобной форме. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 2800.00, NULL, 10, 'img/7.jpg', 0, 1, 10),
(8, 2, 'Animal Pak (44 пакетика)', 'Universal Nutrition', 'Легендарный тренировочный комплекс для элитных атлетов.', 'Легендарный тренировочный комплекс для элитных атлетов. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 4500.00, 5200.00, 10, 'img/8.jpg', 1, 1, 10),
(9, 3, 'Creatine Powder 600г', 'Optimum Nutrition', '100% чистый микронизированный моногидрат креатина.', '100% чистый микронизированный моногидрат креатина. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 2200.00, 2500.00, 10, 'img/9.jpg', 1, 1, 10),
(10, 3, 'Cell-Tech 2.7кг', 'MuscleTech', 'Усовершенствованная креатиновая формула с углеводами.', 'Усовершенствованная креатиновая формула с углеводами. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 5500.00, NULL, 10, 'img/10.jpg', 0, 1, 10),
(11, 3, 'Creatine Xplode 500г', 'Olimp', 'Матрица из 6 передовых форм креатина.', 'Матрица из 6 передовых форм креатина. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 3100.00, 3600.00, 10, 'img/11.jpg', 0, 1, 10),
(12, 3, 'Platinum Creatine 400г', 'MuscleTech', 'Высококачественный HPLC-тестированный креатин.', 'Высококачественный HPLC-тестированный креатин. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 1800.00, NULL, 10, 'img/12.jpg', 0, 1, 10),
(13, 4, 'Serious Mass 5.45кг', 'Optimum Nutrition', '1250 калорий и 50г белка для экстремального набора массы.', '1250 калорий и 50г белка для экстремального набора массы. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 7500.00, 8900.00, 10, 'img/13.jpg', 1, 1, 10),
(14, 4, 'True-Mass 1200 4.7кг', 'BSN', 'Гейнер премиум-класса с невероятным вкусом.', 'Гейнер премиум-класса с невероятным вкусом. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 6900.00, NULL, 10, 'img/14.jpg', 0, 1, 10),
(15, 4, 'Up Your Mass 2.2кг', 'MHP', 'Макросбалансированный гейнер для качественной массы.', 'Макросбалансированный гейнер для качественной массы. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 4500.00, NULL, 10, 'img/15.jpg', 0, 1, 10),
(16, 4, 'Mutant Mass 6.8кг', 'Mutant', 'Легендарный гейнер канадского качества.', 'Легендарный гейнер канадского качества. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 8200.00, 9500.00, 10, 'img/16.jpg', 1, 1, 7),
(17, 5, 'Opti-Men 150 таб', 'Optimum Nutrition', 'Комплексная система оптимизации нутриентов для мужчин.', 'Комплексная система оптимизации нутриентов для мужчин. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 3800.00, 4200.00, 10, 'img/17.jpg', 1, 1, 6),
(18, 5, 'Opti-Women 120 капс', 'Optimum Nutrition', 'Специализированный комплекс для активных женщин.', 'Специализированный комплекс для активных женщин. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 2900.00, NULL, 10, 'img/18.jpg', 1, 1, 10),
(19, 5, 'Omega-3 1000mg 200 капс', 'NOW Foods', 'Высокоочищенный рыбий жир для сердца и суставов.', 'Высокоочищенный рыбий жир для сердца и суставов. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 1900.00, NULL, 10, 'img/19.jpg', 0, 1, 10),
(20, 5, 'ZMA 90 капс', 'Optimum Nutrition', 'Цинк, магний и витамин B6 для восстановления.', 'Цинк, магний и витамин B6 для восстановления. Подробная информация: данный продукт разработан с применением передовых технологий. Идеально подходит для интенсивных тренировок, ускоряет восстановление и помогает достигать максимальных спортивных результатов. Рекомендуется принимать согласно инструкции на упаковке.', 1500.00, NULL, 10, 'img/20.jpg', 0, 1, 10);

-- --------------------------------------------------------

--
-- Структура таблицы `promocodes`
--

CREATE TABLE `promocodes` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_percent` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `promocodes`
--

INSERT INTO `promocodes` (`id`, `code`, `discount_percent`, `is_active`) VALUES
(1, 'DIPLOM2026', 15, 1),
(2, 'IRON10', 10, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `promo_codes`
--

CREATE TABLE `promo_codes` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_percent` int(11) NOT NULL,
  `usage_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `promo_codes`
--

INSERT INTO `promo_codes` (`id`, `code`, `discount_percent`, `usage_count`) VALUES
(1, '123', 1, 0);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Сергей', 'sergey@gmail.com', '$2y$10$wTfVnE6q/3XQk4wOQY/2ueC1e/t3mZ5Q1Y6P2Xk3yJ5K6Z4M6D3e', 'admin', '2026-05-01 02:30:19'),
(2, 'Artem', 'artem.zaharov20055@gmail.com', '$2y$10$LaJop7fMQMP.N0HKjITwT.s8io2CPAPxo.cmoJp3dwHcQQhQdBFTi', 'admin', '2026-05-13 19:42:22'),
(3, 'Артём', 'artem@gmail.com', '$2y$10$C2NTnh/EijUc6.X20VbQXe2VKWVuowHGiVEu.l0GI4b6hV2AVF0Ei', 'user', '2026-06-05 07:36:14');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Индексы таблицы `promocodes`
--
ALTER TABLE `promocodes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Индексы таблицы `promo_codes`
--
ALTER TABLE `promo_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT для таблицы `promocodes`
--
ALTER TABLE `promocodes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `promo_codes`
--
ALTER TABLE `promo_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
