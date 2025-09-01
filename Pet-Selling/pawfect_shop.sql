-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 14, 2025 at 02:45 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pawfect_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `product` varchar(500) NOT NULL,
  `username` varchar(500) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `product` varchar(500) NOT NULL,
  `username` varchar(500) NOT NULL,
  `contact` varchar(500) NOT NULL,
  `address` varchar(500) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `product`, `username`, `contact`, `address`, `date`, `status`) VALUES
(28, 'Canned', 'user', 'contact', 'address', '2025-08-13 23:31:21', 'processing'),
(29, 'Bengal cat', 'user', 'contact', 'address', '2025-08-13 23:31:21', 'deliveried'),
(30, 'Canned', 'user', '0123456789', '1006 main st', '2025-08-14 00:31:09', 'processing'),
(32, 'Alaskan dog', 'user', '0123456789', '1006 main st', '2025-08-14 00:31:09', 'deliveried'),
(34, 'Alaskan dog', 'user', '0123456789', '1006 main st', '2025-08-14 00:38:31', 'deliveried'),
(35, 'cephalexin ', 'user', '0123456789', '1006 main st', '2025-08-14 00:38:31', 'ordered'),
(36, 'Devon Rex', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:01:49', 'ordered'),
(37, 'Alaskan dog', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:01:49', 'ordered'),
(38, 'Affenpinscher', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:01:49', 'ordered'),
(39, 'Bengal cat', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:02:59', 'ordered'),
(40, 'trimethoprim', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:02:59', 'ordered'),
(41, 'Alaskan dog', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:02:59', 'ordered'),
(42, 'air delate', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:02:59', 'ordered'),
(43, 'cephalexin ', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:02:59', 'ordered'),
(44, 'American Bulldog', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:02:59', 'ordered'),
(45, 'cephalexin ', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:07:01', 'ordered'),
(46, 'British Shorthair', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:07:01', 'ordered'),
(47, 'Devon Rex', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:07:01', 'ordered'),
(48, 'American Bulldog', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:07:01', 'ordered'),
(49, 'air delate', 'ratur', '778944566', 'raj maga ramp', '2025-08-14 16:07:01', 'ordered');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(25) NOT NULL,
  `product` varchar(500) NOT NULL,
  `details` varchar(500) NOT NULL,
  `image` text NOT NULL,
  `old_price` varchar(500) NOT NULL,
  `current_price` varchar(500) NOT NULL,
  `category` varchar(500) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product`, `details`, `image`, `old_price`, `current_price`, `category`, `date`) VALUES
(6, 'Affenpinscher', 'Loyal, curious, and famously amusing, this almost-human toy dog is fearless out of all proportio…', '../images/1755168076dog (4).jpg', '16900', '15600', 'dog', '2025-08-13 20:52:48'),
(9, 'air delate', 'Loyal, curious, and famously amusing, this almost-human toy dog is fearless out of all proportio…', '../images/1755098913dog (3).jpg', '13000', '10000', 'dog', '2025-08-13 20:58:18'),
(10, 'Akita', 'His size, strength, and unflagging spirit have earned the Airedale Terrier the nickname The King…', '../images/1755098959dog (2).jpg', '13500', '13000', 'dog', '2025-08-13 20:59:19'),
(11, 'Alaskan dog', 'His size, strength, and unflagging spirit have earned the Airedale Terrier the His size, strength, and unflagging spirit have earned the Airedale Terrier the ', '../images/1755099000dog (4).jpg', '84000', '80000', 'dog', '2025-08-13 21:00:00'),
(12, 'American Bulldog', 'American Bulldogs are a wellbalanced athletic dog that demonstrate great strength, endurance…', '../images/1755099044dog (1).webp', '100000', '95000', 'dog', '2025-08-13 21:00:44'),
(13, 'Devon Rex', 'The Devon Rex is a tall-eared, short-haired breed of cat that emerged in England during the late 1950s. The breed is known for its atypical appearance, with an oddly ', '../images/1755099122cat (1).jpg', '17000', '16800', 'cat', '2025-08-13 21:02:02'),
(14, 'Bengal cat', 'The Bengal cat is a breed of hybrid cat created from crossing of an Asian leopard cat with domestic cats, especially the spotted Egyptian Mau.', '../images/1755099166cat (2).jpg', '25000', '23000', 'cat', '2025-08-13 21:02:46'),
(15, 'Birman', 'The Birman, also called the \"Sacred Cat of Burma\", is a domestic cat breed. The Birman is a long-haired, colour-pointed cat distinguished by a silky coat, deep blue eyes, and contrasting white \"gloves\" on each paw. The breed name is derived from Birmanie, the French form of Burma. ', '../images/1755099254cat (1).webp', '25000', '20000', 'cat', '2025-08-13 21:04:14'),
(16, 'British Shorthair', 'The British Shorthair is the pedigree version of the traditional British domestic cat, with a distinctively stocky body, thick coat, and broad face. The most familiar colour variant is the \"British Blue\", with a solid grey-blue coat, pineapple eyes, and a medium-sized tail.', '../images/1755099303cat (3).jpg', '300000', '299999', 'cat', '2025-08-13 21:05:03'),
(17, 'Raw foodism,', 'Raw foodism, also known as rawism or a raw food diet, is the dietary practice of eating only or mostly food that is uncooked and unprocessed', '../images/1755099464foods (2).webp', '3500', '3000', 'foods', '2025-08-13 21:07:44'),
(18, 'Canned', 'Canned. Most dogs love canned, or wet, food; it has a long shelf life and is easy to find at any supermarket, but it can be expensive. For some owners ...', '../images/1755099520medicine (1).webp', '6000', '5805', 'foods', '2025-08-13 21:08:40'),
(19, 'penicillin', 'Non-steroidal anti-inflammatories', '../images/1755099676medicine (2).jpg', '11000', '10000', 'medicine', '2025-08-13 21:11:16'),
(20, 'trimethoprim', 'these common drugs reduce swelling', '../images/1755099727medic.jpg', '7500', '6300', 'medicine', '2025-08-13 21:12:07'),
(21, 'cephalexin ', 'Examples include carprofen', '../images/1755099773medicine (3).jpg', '5520', '5415', 'medicine', '2025-08-13 21:12:53'),
(22, 'New Dog', 'Loyal, curious, and famously amusing, this almost-human toy dog is fearless out of all proportio…', '../images/1755112226dog (3).jpg', '7500', '7100', 'dog', '2025-08-14 00:40:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(500) NOT NULL,
  `contact` varchar(500) NOT NULL,
  `address` varchar(500) NOT NULL,
  `password` text NOT NULL,
  `role` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `contact`, `address`, `password`, `role`) VALUES
(1, 'user', '0123456789', '1006 main st', '123', 'user'),
(2, 'admin', '0123422323', 'head office', 'admin', 'admin'),
(5, 'veran', '0123482853', '7800 col', '123', 'user'),
(14, 'ratur', '778944566', 'raj maga ramp', '123', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
