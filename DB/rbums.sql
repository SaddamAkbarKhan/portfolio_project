-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 26, 2025 at 12:06 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rbums`
--

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL,
  `icon` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `menu_order` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `title`, `icon`, `url`, `description`, `menu_order`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Menus', 'fas fa-ellipsis-h', '#', '', NULL, '2024-07-31 23:48:44', NULL, NULL),
(2, 'Roles', ' fas fa-hand-sparkles', '#', '', NULL, '2024-07-31 23:58:28', NULL, NULL),
(3, 'Permissions', 'fas fa-check-square', '#', '', NULL, '2024-08-01 00:00:23', NULL, NULL),
(4, 'Users', ' fas fa-users', '#', '', NULL, '2024-08-01 00:01:27', NULL, NULL),
(6, 'User Management', 'fas fa-user-cog', '#', 'User Management', 999, '2025-06-09 08:41:27', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `show_in_menu` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `menu_id`, `title`, `description`, `show_in_menu`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Can view Menus list', 'Can view menus list', 1, '2024-08-01 00:09:41', NULL, NULL),
(2, 1, 'Can Add New Menu', 'Can Add New Menu', 1, '2024-08-01 00:11:27', NULL, NULL),
(3, 1, 'Can Edit Menu', 'Can Edit Menu', 0, '2024-08-01 00:13:31', NULL, NULL),
(4, 1, 'Can Delete Menu', 'Can Delete Menu', 0, '2024-08-01 00:17:41', NULL, NULL),
(5, 2, 'Can View Roles List', 'Can View Roles List', 1, '2024-08-01 00:25:03', NULL, NULL),
(6, 2, 'Can Add New Role', 'Can Add New Role', 1, '2024-08-01 04:02:30', NULL, NULL),
(7, 2, 'Can Edit Role', 'Can Edit Role', 0, '2024-08-01 04:03:56', NULL, NULL),
(8, 2, 'Can Delete Role', 'Can Delete Role', 0, '2024-08-01 04:21:18', NULL, NULL),
(9, 3, 'Can View Permissions List', 'Can View Permissions List', 1, '2024-08-01 04:22:30', NULL, NULL),
(10, 3, 'Can Add New Permission', 'Can Add New Permission', 1, '2024-08-01 04:23:49', NULL, NULL),
(11, 3, 'Can Edit Permission', 'Can Edit Permission', 0, '2024-08-01 04:27:36', NULL, NULL),
(12, 3, 'Can Delete Permission', 'Can Delete Permission', 0, '2024-08-01 04:28:28', NULL, NULL),
(13, 4, 'Can View Users List', 'Can View Users List', 1, '2024-08-01 04:29:15', NULL, NULL),
(14, 4, 'Can Add New Users', 'Can Add New Users', 1, '2024-08-01 04:31:10', NULL, NULL),
(15, 4, 'Can Edit Users', 'Can Edit Users', 0, '2024-08-01 04:32:36', NULL, NULL),
(16, 4, 'Can Delete User', 'Can Delete User', 0, '2024-08-01 04:33:43', NULL, NULL),
(18, 6, 'Can Change Password', 'Can Change Password', 1, '2025-06-09 08:42:33', NULL, NULL),
(19, 6, 'Can Log Out', 'Can Log Out', 1, '2025-06-10 07:20:12', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `permission_role`
--

CREATE TABLE `permission_role` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permission_role`
--

INSERT INTO `permission_role` (`id`, `role_id`, `permission_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(17, 2, 1, '2024-08-01 20:41:00', NULL, NULL),
(18, 2, 5, '2024-08-01 20:41:00', NULL, NULL),
(19, 2, 9, '2024-08-01 20:41:00', NULL, NULL),
(20, 2, 13, '2024-08-01 20:41:00', NULL, NULL),
(55, 1, 1, '2025-06-10 07:20:24', NULL, NULL),
(56, 1, 2, '2025-06-10 07:20:24', NULL, NULL),
(57, 1, 3, '2025-06-10 07:20:24', NULL, NULL),
(58, 1, 4, '2025-06-10 07:20:24', NULL, NULL),
(59, 1, 5, '2025-06-10 07:20:24', NULL, NULL),
(60, 1, 6, '2025-06-10 07:20:24', NULL, NULL),
(61, 1, 7, '2025-06-10 07:20:24', NULL, NULL),
(62, 1, 8, '2025-06-10 07:20:24', NULL, NULL),
(63, 1, 9, '2025-06-10 07:20:24', NULL, NULL),
(64, 1, 10, '2025-06-10 07:20:24', NULL, NULL),
(65, 1, 11, '2025-06-10 07:20:24', NULL, NULL),
(66, 1, 12, '2025-06-10 07:20:24', NULL, NULL),
(67, 1, 13, '2025-06-10 07:20:24', NULL, NULL),
(68, 1, 14, '2025-06-10 07:20:24', NULL, NULL),
(69, 1, 15, '2025-06-10 07:20:24', NULL, NULL),
(70, 1, 16, '2025-06-10 07:20:24', NULL, NULL),
(71, 1, 18, '2025-06-10 07:20:24', NULL, NULL),
(72, 1, 19, '2025-06-10 07:20:24', NULL, NULL),
(73, 3, 2, '2025-06-16 15:33:50', NULL, NULL),
(74, 3, 10, '2025-06-16 15:33:50', NULL, NULL),
(75, 3, 6, '2025-06-16 15:33:50', NULL, NULL),
(76, 3, 18, '2025-06-16 15:33:50', NULL, NULL),
(77, 3, 19, '2025-06-16 15:33:50', NULL, NULL),
(78, 3, 14, '2025-06-16 15:33:50', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `level` int(11) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `title`, `level`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Super Admin', 10, 'Saddam', '2024-08-01 04:35:49', NULL, NULL),
(2, 'Cashier', 1, 'Cashier', '2024-08-01 20:41:00', NULL, NULL),
(3, 'Sale Man', 3, 'Sale Man', '2025-06-16 15:33:50', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_user`
--

CREATE TABLE `role_user` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_user`
--

INSERT INTO `role_user` (`id`, `user_id`, `role_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(11, 2, 2, '2024-08-04 01:49:21', NULL, NULL),
(12, 1, 1, '2024-08-04 01:49:31', NULL, NULL),
(16, 3, 1, '2025-06-09 07:34:35', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `route_name` varchar(255) NOT NULL,
  `route_script` varchar(255) NOT NULL,
  `is_default` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`id`, `permission_id`, `route_name`, `route_script`, `is_default`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'All Menus', 'menus_list.php', 1, '2024-08-01 00:09:41', NULL, NULL),
(2, 2, 'Add New Menu', 'menu_new.php', 1, '2024-08-01 00:11:27', NULL, NULL),
(3, 2, 'New Menu Act', 'menu_new_act.php', 0, '2024-08-01 00:11:27', NULL, NULL),
(4, 3, 'Edit Menu', 'menu_edit.php', 1, '2024-08-01 00:13:31', NULL, NULL),
(5, 3, 'Edit Menu Act', 'menu_edit_act.php', 0, '2024-08-01 00:13:31', NULL, NULL),
(6, 4, 'Delete Menu', 'menu_delete.php', 1, '2024-08-01 00:17:41', NULL, NULL),
(7, 5, 'All Roles', 'roles_list.php', 1, '2024-08-01 00:25:03', NULL, NULL),
(8, 6, 'Add New Role', 'roles_new.php', 1, '2024-08-01 04:02:30', NULL, NULL),
(9, 6, 'New Role Act', 'roles_new_act.php', 0, '2024-08-01 04:02:30', NULL, NULL),
(10, 7, 'Edit Role', 'roles_edit.php', 1, '2024-08-01 04:03:56', NULL, NULL),
(11, 7, 'Edit Role', 'roles_edit_act.php', 0, '2024-08-01 04:03:56', NULL, NULL),
(12, 8, 'Delete Role', 'roles_delete.php', 1, '2024-08-01 04:21:18', NULL, NULL),
(13, 9, 'All Permissions List', 'permission_list.php', 1, '2024-08-01 04:22:30', NULL, NULL),
(14, 10, 'Add New Permission', 'permission_new.php', 1, '2024-08-01 04:23:49', NULL, NULL),
(15, 10, 'Add New Permission Act', 'permission_new_act.php', 0, '2024-08-01 04:23:49', NULL, NULL),
(16, 11, 'Permission Edit', 'permission_edit.php', 1, '2024-08-01 04:27:36', NULL, NULL),
(17, 11, 'Permission Edit  Act', 'permission_edit_act.php', 0, '2024-08-01 04:27:36', NULL, NULL),
(18, 12, 'Delete Permission', 'permission_delete.php', 1, '2024-08-01 04:28:28', NULL, NULL),
(20, 13, 'All Users', 'users_list.php', 1, '2024-08-01 04:29:28', NULL, NULL),
(21, 14, 'Add New User', 'users_new.php', 1, '2024-08-01 04:31:10', NULL, NULL),
(22, 14, 'Add New User Act', 'users_new_act.php', 0, '2024-08-01 04:31:10', NULL, NULL),
(25, 15, 'Edit User', 'users_edit.php', 1, '2024-08-01 04:32:51', NULL, NULL),
(26, 15, 'Edit User Act', 'users_edit_act.php', 0, '2024-08-01 04:32:51', NULL, NULL),
(27, 16, 'Delete Users', 'users_delete.php', 1, '2024-08-01 04:33:43', NULL, NULL),
(28, 17, 'Add Specialization', 'specialization_new.php', 1, '2024-11-11 11:45:54', NULL, NULL),
(29, 17, 'Add Specialization Act', 'specialization_new_act.php', 0, '2024-11-11 11:45:54', NULL, NULL),
(30, 18, 'Change Password', 'change_password.php', 1, '2025-06-09 08:42:33', NULL, NULL),
(31, 18, 'Change Password Act', 'change_password_act.php', 0, '2025-06-09 08:42:33', NULL, NULL),
(32, 19, 'Logout', 'logout.php', 1, '2025-06-10 07:20:12', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `default_home` varchar(400) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `contact`, `password`, `default_home`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Saddam (Super  Admin)', 'Saddam', 'saddamakbar777@gmail.com', '03039888908', '7b52009b64fd0a2a49e6d8a939753077792b0554', NULL, '2024-08-01 04:37:33', NULL, NULL),
(2, 'Sajid (Cashier)', 'sajid', 'sajid@gmail.com', '03439035720', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', NULL, '2024-08-01 20:41:41', NULL, NULL),
(3, 'Naeem', 'Naeem', 'Naeem@gmail.com', '03039888908', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'index.php', '2025-06-09 07:29:45', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_user`
--
ALTER TABLE `role_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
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
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `permission_role`
--
ALTER TABLE `permission_role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `role_user`
--
ALTER TABLE `role_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
