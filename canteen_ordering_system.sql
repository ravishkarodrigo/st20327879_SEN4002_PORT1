-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Sep 01, 2025 at 07:30 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `canteen_ordering_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `description`, `is_active`) VALUES
(1, 'Main Courses', 'Hearty meals to keep you going', 1),
(2, 'Snacks', 'Quick bites for between classes', 1),
(3, 'Beverages', 'Hot and cold drinks', 1),
(4, 'Desserts', 'Sweet treats to finish your meal', 1);

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `item_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`item_id`, `category_id`, `name`, `description`, `price`, `image_url`, `is_available`) VALUES
(1, 1, 'Chicken Curry', 'Tender chicken in rich curry sauce with rice', 300.00, 'chicken_curry.jpg', 1),
(2, 1, 'Vegetable Pasta', 'Fresh vegetables with penne pasta in tomato sauce', 500.00, 'veg_pasta.jpg', 1),
(3, 1, 'Beef Burger', 'Juicy beef patty with cheese and veggies', 340.00, 'beef_burger.jpg', 1),
(4, 2, 'French Fries', 'Crispy golden fries with ketchup', 600.00, 'fries.jpg', 1),
(5, 2, 'Vegetable Spring Rolls', 'Crispy spring rolls with dipping sauce', 200.00, 'spring_rolls.jpg', 1),
(6, 3, 'Coffee', 'Freshly brewed coffee', 150.00, 'coffee.jpg', 1),
(7, 3, 'Orange Juice', 'Freshly squeezed orange juice', 200.00, 'orange_juice.jpg', 1),
(8, 4, 'Chocolate Cake', 'Rich chocolate cake with frosting', 150.00, 'chocolate_cake.jpg', 1),
(9, 4, 'Fruit Salad', 'Seasonal fresh fruits', 300.00, 'fruit_salad.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `pickup_time` datetime NOT NULL,
  `status` enum('pending','preparing','ready','completed') DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL,
  `special_instructions` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_date`, `pickup_time`, `status`, `total_amount`, `special_instructions`) VALUES
(1, 3, '2025-08-20 04:57:11', '2025-08-20 09:00:00', 'pending', 450.00, ''),
(2, 3, '2025-08-21 07:36:49', '2025-08-21 09:00:00', 'pending', 350.00, ''),
(3, 3, '2025-08-21 07:42:48', '2025-08-21 08:30:00', 'ready', 200.00, ''),
(4, 3, '2025-08-21 08:47:55', '2025-08-21 11:00:00', 'pending', 1140.00, ''),
(5, 4, '2025-08-21 09:39:51', '2025-08-21 10:30:00', 'ready', 700.00, ''),
(6, 4, '2025-08-21 09:47:47', '2025-08-21 08:30:00', 'pending', 300.00, ''),
(7, 4, '2025-08-21 10:36:11', '2025-08-21 09:00:00', 'pending', 500.00, ''),
(8, 2, '2025-08-22 02:59:22', '2025-08-22 10:30:00', 'pending', 300.00, ''),
(9, 5, '2025-08-22 08:48:52', '2025-08-22 15:00:00', 'pending', 500.00, 'i don\'t have  instractions'),
(10, 5, '2025-08-22 14:32:28', '2025-08-22 09:30:00', 'pending', 640.00, ''),
(11, 5, '2025-08-22 14:36:23', '2025-08-22 08:30:00', 'pending', 640.00, ''),
(12, 2, '2025-08-23 04:56:13', '2025-08-23 08:30:00', 'completed', 200.00, ''),
(13, 6, '2025-08-23 12:55:59', '2025-08-23 09:30:00', 'completed', 300.00, ''),
(14, 2, '2025-08-24 08:14:13', '2025-08-24 15:00:00', 'completed', 700.00, ''),
(15, 6, '2025-08-28 06:31:20', '2025-08-28 10:00:00', 'pending', 500.00, ''),
(16, 6, '2025-08-30 05:14:09', '2025-08-30 09:00:00', 'completed', 350.00, '');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `customization` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `item_id`, `quantity`, `price`, `customization`) VALUES
(1, 1, 9, 1, 300.00, NULL),
(2, 1, 8, 1, 150.00, NULL),
(3, 2, 7, 1, 200.00, NULL),
(4, 2, 8, 1, 150.00, NULL),
(5, 3, 7, 1, 200.00, NULL),
(6, 4, 3, 1, 340.00, NULL),
(7, 4, 1, 1, 300.00, NULL),
(8, 4, 2, 1, 500.00, NULL),
(9, 5, 2, 1, 500.00, NULL),
(10, 5, 7, 1, 200.00, NULL),
(11, 6, 7, 1, 200.00, NULL),
(12, 6, 6, 1, 100.00, NULL),
(13, 7, 7, 1, 200.00, NULL),
(14, 7, 1, 1, 300.00, NULL),
(15, 8, 7, 1, 200.00, NULL),
(16, 8, 6, 1, 100.00, NULL),
(17, 9, 2, 1, 500.00, NULL),
(18, 10, 1, 1, 300.00, NULL),
(19, 10, 3, 1, 340.00, NULL),
(20, 11, 1, 1, 300.00, NULL),
(21, 11, 3, 1, 340.00, NULL),
(22, 12, 7, 1, 200.00, NULL),
(23, 13, 6, 1, 100.00, NULL),
(24, 13, 7, 1, 200.00, NULL),
(25, 14, 2, 1, 500.00, NULL),
(26, 14, 5, 1, 200.00, NULL),
(27, 15, 2, 1, 500.00, NULL),
(28, 16, 7, 1, 200.00, NULL),
(29, 16, 8, 1, 150.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `time_slots`
--

CREATE TABLE `time_slots` (
  `slot_id` int(11) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `max_orders` int(11) DEFAULT 20
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `time_slots`
--

INSERT INTO `time_slots` (`slot_id`, `start_time`, `end_time`, `is_available`, `max_orders`) VALUES
(1, '08:00:00', '08:30:00', 1, 20),
(2, '08:30:00', '09:00:00', 1, 20),
(3, '09:00:00', '09:30:00', 1, 20),
(4, '09:30:00', '10:00:00', 1, 20),
(5, '10:00:00', '10:30:00', 1, 20),
(6, '10:30:00', '11:00:00', 1, 20),
(7, '11:00:00', '11:30:00', 1, 20),
(8, '11:30:00', '12:00:00', 1, 20),
(9, '12:00:00', '12:30:00', 1, 20),
(10, '12:30:00', '13:00:00', 1, 20),
(11, '13:00:00', '13:30:00', 1, 20),
(12, '13:30:00', '14:00:00', 1, 20),
(13, '14:00:00', '14:30:00', 1, 20),
(14, '14:30:00', '15:00:00', 1, 20),
(15, '15:00:00', '15:30:00', 1, 20),
(16, '15:30:00', '16:00:00', 1, 20);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('student','staff','admin') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `full_name`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$zF86lXFC354.03Q0ak21Aue5vDW3NuiS3vg4RBMR3zcN6DU6nYtQu', 'admin@canteen.com', 'System Admin', 'admin', '2025-08-06 11:37:57'),
(2, 'ann', '$2y$10$g4frEn.q.rCr0qQzqsnxrOkpDqF6Q64VyR2wcX53eCxKRelujbaau', 'ann@gmail.com', 'Ann Perera', 'student', '2025-08-06 11:49:01'),
(3, 'ravi', '$2y$10$19lU4xWjW0gX9Ta9DI8T5uy8lpLyxuIw1qB2efYdkX7aDUsua6h6y', 'ravishkarodrigo@gmail.om', 'Ravishka Rodrigo', 'student', '2025-08-06 13:08:46'),
(4, 'shevin', '$2y$10$O8RcxVrmepxizXwTEJc5B.sc6NJzxwmJgxv/MPz8GPsBLGNCfT87e', 'shevin@gmail.com', 'Shevin Wickramsinghe', 'student', '2025-08-21 09:38:45'),
(5, 'madhawa07', '$2y$10$n/Iwqc2jGvyTXm8YXMPwQOL4Vtu7rlxNXf.8JiOSgRrQI5Rm549Xa', 'madhawathathsara75@gmail.com', 'Madhawa Thathsara', 'student', '2025-08-22 08:42:52'),
(6, 'Jhon', '$2y$10$XUhOmMmzpCdzFsBjAP7dwuN54D74HmXEo5OITek0ne2JBFFvXn232', 'Jhon@gmail.com', 'Jhon', 'student', '2025-08-23 05:27:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `time_slots`
--
ALTER TABLE `time_slots`
  ADD PRIMARY KEY (`slot_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `time_slots`
--
ALTER TABLE `time_slots`
  MODIFY `slot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `menu_items` (`item_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
