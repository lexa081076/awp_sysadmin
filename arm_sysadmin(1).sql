-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Хост: localhost:3306
-- Время создания: Май 03 2026 г., 18:30
-- Версия сервера: 5.7.24
-- Версия PHP: 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `arm_sysadmin`
--

-- --------------------------------------------------------

--
-- Структура таблицы `equipment`
--

CREATE TABLE `equipment` (
  `id` int(11) NOT NULL,
  `inv_number` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `employee` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `equipment`
--

INSERT INTO `equipment` (`id`, `inv_number`, `name`, `type`, `employee`, `status`) VALUES
(1, 'INV-001', 'Системный блок DEPO Neo 285', 'ПК', 'Иванов А.П.', 'active'),
(2, 'INV-002', 'Монитор LG 24MK430H', 'Монитор', 'Иванов А.П.', 'active'),
(3, 'INV-003', 'Ноутбук Lenovo ThinkPad E15', 'Ноутбук', 'Петрова М.С.', 'active'),
(4, 'INV-004', 'МФУ Brother DCP-L2532WR', 'МФУ', 'Отдел кадров', 'maintenance'),
(5, 'INV-005', 'Принтер HP LaserJet Pro M404dn', 'Принтер', 'Бухгалтерия', 'repair'),
(6, 'INV-006', 'Сетевой коммутатор D-Link DGS-1210', 'Сетевое оборудование', 'Серверная', 'active'),
(7, 'INV-007', 'Ноутбук ASUS TUF Gaming F15', 'Ноутбук', 'Сидоров К.В.', 'active'),
(8, 'INV-008', 'Моноблок Apple iMac 24\"', 'ПК', 'Директор', 'active'),
(9, 'INV-009', 'Проектор Epson EB-X06', 'Проектор', 'Переговорная', 'maintenance'),
(10, 'INV-010', 'Сервер HP ProLiant DL360', 'Сервер', 'Серверная', 'active'),
(11, 'INV-011', 'Клавиатура Logitech K120', 'Периферия', 'Бухгалтерия', 'active'),
(12, 'INV-012', 'Мышь Logitech M185', 'Периферия', 'Бухгалтерия', 'active'),
(13, 'INV-013', 'Ноутбук HUAWEI MateBook D14', 'Ноутбук', 'Козлова Е.А.', 'repair'),
(14, 'INV-014', 'МФУ Canon i-SENSYS MF449dw', 'МФУ', 'Секретариат', 'active'),
(15, 'INV-015', 'Сканер Epson Perfection V39', 'Сканер', 'Архив', 'maintenance');

-- --------------------------------------------------------

--
-- Структура таблицы `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `employee` varchar(100) NOT NULL,
  `equipment_name` varchar(100) DEFAULT NULL,
  `problem` text,
  `created_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'new'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `requests`
--

INSERT INTO `requests` (`id`, `employee`, `equipment_name`, `problem`, `created_date`, `status`) VALUES
(1, 'Иванов А.П.', 'HP LaserJet Pro', 'Не печатает, замятие бумаги', '2026-03-15', 'done'),
(2, 'Петрова М.С.', 'Dell OptiPlex 7080', 'Замена картриджа', '2026-03-14', 'done'),
(3, 'Сидоров К.В.', 'Lenovo ThinkPad X1', 'Не загружается Windows', '2026-03-13', 'done'),
(4, 'Козлова Е.А.', 'Canon MF644Cdw', 'Плохое качество печати', '2026-03-12', 'done'),
(5, 'Пупкин В.П', 'монитор LG 22M35A', 'не выводит изображение', '2026-04-20', 'done');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` varchar(20) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `role`) VALUES
(1, 'admin', 'k750fxp780', 'Администратор', 'admin'),
(2, 'test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Тестовый', 'user');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `equipment`
--
ALTER TABLE `equipment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT для таблицы `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
