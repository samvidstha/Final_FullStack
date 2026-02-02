-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 02, 2026 at 11:25 AM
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
-- Database: `Library`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `total_copies` int(11) DEFAULT NULL,
  `available_copies` int(11) DEFAULT NULL,
  `genre` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `year`, `total_copies`, `available_copies`, `genre`) VALUES
(1, 'Chocolate', 'SUNG', 1900, 10, 5, 'Action'),
(2, 'Hinkopp', 'Roald', 1900, 1, 1, 'Cartoon'),
(3, 'Clean Code', 'Robert C. Martin', 2008, 5, 3, 'Programming'),
(4, 'Introduction to Algorithms', 'Thomas H. Cormen', 2009, 4, 2, 'Computer Science'),
(5, 'The Pragmatic Programmer', 'Andrew Hunt', 1999, 6, 4, 'Programming'),
(6, 'Design Patterns', 'Erich Gamma', 1994, 3, 1, 'Software Engineering'),
(7, 'Python Crash Course', 'Eric Matthes', 2016, 7, 5, 'Programming'),
(8, 'Artificial Intelligence: A Modern Approach', 'Stuart Russell', 2021, 4, 2, 'Artificial Intelligence'),
(9, 'Data Structures and Algorithms in Java', 'Robert Lafore', 2017, 5, 3, 'Computer Science'),
(10, 'Database System Concepts', 'Abraham Silberschatz', 2019, 6, 4, 'Database'),
(11, 'Operating System Concepts', 'Abraham Silberschatz', 2018, 5, 2, 'Operating Systems'),
(12, 'Computer Networks', 'Andrew S. Tanenbaum', 2010, 4, 2, 'Networking'),
(13, 'The Alchemist', 'Paulo Coelho', 1988, 8, 6, 'Fiction'),
(14, '1984', 'George Orwell', 1949, 6, 4, 'Fiction'),
(15, 'Atomic Habits', 'James Clear', 2018, 7, 5, 'Self-Help'),
(16, 'Rich Dad Poor Dad', 'Robert Kiyosaki', 1997, 6, 4, 'Finance'),
(17, 'Think and Grow Rich', 'Napoleon Hill', 1937, 5, 3, 'Self-Help'),
(18, 'Deep Work', 'Cal Newport', 2016, 4, 2, 'Productivity'),
(19, 'Sapiens', 'Yuval Noah Harari', 2014, 6, 4, 'History'),
(20, 'The Psychology of Money', 'Morgan Housel', 2021, 5, 3, 'Finance'),
(21, 'A Brief History of Time', 'Stephen Hawking', 1988, 4, 2, 'Science'),
(22, 'The Lean Startup', 'Eric Ries', 2011, 5, 3, 'Business'),
(23, 'Bankai', 'Hajus Oil', 2013, 1, 1, 'General'),
(24, 'Super Family', 'Poilk Miuh', 2019, 1, 1, 'General'),
(25, 'Super Spped', 'Charlie', 1900, 100, 3, 'Action'),
(28, 'Honey Comb', 'David Putra', 2311, 1, 1, 'General'),
(30, 'Jolly Boy', 'Charlie Chaplin', 2008, 19, 1, 'Cartoon'),
(34, 'Super Human', 'Yung Boi', 2001, 1, 1, 'Comedy'),
(35, 'TMKOC', 'Charlie Chaplin', 2001, 1, 1, 'Cartoon'),
(36, 'Stranger Things', 'Duffer Brothers', 2019, 1, 1, 'Sci-Fi'),
(37, 'Super Bros', 'Gun Ji', 2018, 233, 23, 'Cartoon');

-- --------------------------------------------------------

--
-- Table structure for table `book_requests`
--

CREATE TABLE `book_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(150) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `genre` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(6, 'Admin', 'admin@library.com', '$2y$10$R7w8dLjRNigZztE.Ew4ItOq8t1gqH9K9Ug5IPbzOsnWlBnaIaf7c6', 'admin'),
(7, 'Siri Shrestha', 'siri@gmail.com', '$2y$10$2pkPULgDmh0DpwEOxQLequK5Vsg16hlEUkV7z1MauFcOyKAIgUYCS', 'user'),
(9, 'Kushal Shrestha', 'kushal@gmail.com', '$2y$10$8z5/5BWiXApk8a7C0Wv55uigtQVX2iQfWa2PYagUAc8y30DzbdYS2', 'user'),
(10, 'Pranish Mulmi', 'pranish@gmail.com', '$2y$10$2fAjxGYg1jZDRN.ECmnfA.6EoJCcRaaZwZXxxrO3IETUbYkp4KFjy', 'user'),
(11, 'Ram Shrestha', 'rammu@gmail.com', '$2y$10$Ygc/b1FqoTLUqB7B7PO7ouq9Zm98XBvMrWPOfQe9iaIxt.gwJO1DK', 'user'),
(16, 'Chhabi Maharjan', 'chhabi@gmail.com', '$2y$10$YyeJaJmPTcUOzzVzXCgsRuUKUAGmo/rC0lUCt4Ysat1aCAvVCsCMm', 'user'),
(17, 'Human Being', 'human@gmail.com', '$2y$10$uyEAja7mvyPxn6BZ2fbDmO5dMB0dvENiVxXW4WD3PQwPrengPMM52', 'user'),
(19, 'Rashik Khadka', 'rashik@gmail.com', '$2y$10$j9FnJ2UbdcxuPkpz5BCKCOjFty9x9ulyuaS4EyeNMb7.dNGxttVVK', 'user'),
(20, 'Sambeg Shrestha', 'pok@gmail.com', '$2y$10$gXOtW1CA.1XTh30vvqIyv.m28XBznTY.xBJz9q7ExXVHzPYPj86Si', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book_requests`
--
ALTER TABLE `book_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `book_requests`
--
ALTER TABLE `book_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
