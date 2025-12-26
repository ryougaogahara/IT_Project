
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `events` (`id`, `title`, `start_datetime`, `end_datetime`, `description`) VALUES
(2, 'cc', '2024-11-30 02:14:00', '2024-12-19 16:14:00', 'segssfgf'),
(3, 'cc', '2024-11-26 14:09:00', '2024-11-22 14:13:00', 'あああ'),
(4, 'cc', '2024-11-26 14:17:00', '2024-11-26 19:15:00', 'eerr'),
(8, 'cc', '2024-11-03 14:56:00', '2024-11-03 16:57:00', 'aaaa'),
(12, 'sss', '2024-11-04 16:00:00', '2024-11-04 17:00:00', 'ssss'),
(13, 'aaaaaa', '2024-11-18 16:00:00', '2024-11-18 18:00:00', 'sss'),
(14, 'test', '2024-11-04 16:05:00', '2024-11-04 17:06:00', 'test'),
(15, 'test', '2024-12-02 14:10:00', '2024-12-02 18:00:00', 'test'),
(16, 'test1206', '2024-12-05 15:15:00', '2024-12-05 16:26:00', '1206'),
(17, 'test1206', '2024-12-05 15:15:00', '2024-12-05 16:26:00', '1206'),
(18, 'test1206', '2024-12-05 15:15:00', '2024-12-05 16:26:00', '1206'),
(19, 'test1210', '2024-12-05 15:15:00', '2024-12-05 16:26:00', '1210'),
(20, 'test1210', '2024-12-05 15:15:00', '2024-12-05 16:26:00', '1210'),
(23, '1007', '2024-10-07 13:24:00', '2024-10-07 13:27:00', '1007'),
(25, '202500101', '2025-01-01 13:28:00', '2025-01-01 13:29:00', '202500101');

CREATE TABLE `users` (
  `id` int(50) NOT NULL,
  `userName` varchar(255) NOT NULL,
  `userEmail` varchar(255) NOT NULL,
  `userPassword` varchar(255) NOT NULL,
  `userKey` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `users` (`id`, `userName`, `userEmail`, `userPassword`, `userKey`) VALUES
(1, 'test', 'test@test.test1', '$2y$10$BSNKrPXZwJJ4bKt/KbsuQOL3ueOn8FKbCRjnaxXYJhb8tZ2Ih7BXy', 0),
(7, 'ryouga', 'ryouga@i.ryouga', '$2y$10$.KAatvgNbkj7WzmWzDMgBOVATLPXTLfzfOfSDo5iqKEkuLU.cpJq2', 0);


ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

ALTER TABLE `users`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;
