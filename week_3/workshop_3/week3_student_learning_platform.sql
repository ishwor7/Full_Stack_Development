SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;


CREATE TABLE `Category` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `Category` (`CategoryID`, `CategoryName`) VALUES
(1, 'Tutorial'),
(2, 'Video'),
(3, 'Documentation');

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `CourseName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `Course` (`CourseID`, `CourseName`, `Description`) VALUES
(1, 'Web Development', 'Learn HTML, CSS, PHP and JavaScript.'),
(2, 'Database Management', 'Learn SQL and database management.'),
(3, 'Cyber Security', 'Learn about network and computer security.');
CREATE TABLE `CourseResources` (
`CourseName` varchar(100)
,`Title` varchar(150)
,`CategoryName` varchar(100)
);

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `ResourceURL` varchar(255) DEFAULT NULL,
  `CourseID` int(11) NOT NULL,
  `CategoryID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `Resource` (`ResourceID`, `Title`, `Description`, `ResourceURL`, `CourseID`, `CategoryID`) VALUES
(1, 'HTML Basics', 'Introduction to HTML.', 'https://www.w3schools.com/html/', 1, 1),
(2, 'CSS Tutorial', 'Learn website styling.', 'https://www.w3schools.com/css/', 1, 2),
(3, 'SQL Introduction', 'Learn basic SQL queries.', 'https://www.w3schools.com/sql/', 2, 1),
(4, 'Database Documentation', 'MySQL official documentation.', 'https://dev.mysql.com/doc/', 2, 3);


ALTER TABLE `Category`
  ADD PRIMARY KEY (`CategoryID`);

ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`);

ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`),
  ADD KEY `CategoryID` (`CategoryID`);


ALTER TABLE `Category`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
DROP TABLE IF EXISTS `CourseResources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cy4a250014`@`localhost` SQL SECURITY DEFINER VIEW `CourseResources`  AS SELECT `Course`.`CourseName` AS `CourseName`, `Resource`.`Title` AS `Title`, `Category`.`CategoryName` AS `CategoryName` FROM ((`Resource` join `Course` on(`Resource`.`CourseID` = `Course`.`CourseID`)) join `Category` on(`Resource`.`CategoryID` = `Category`.`CategoryID`)) ;


ALTER TABLE `Resource`
  ADD CONSTRAINT `Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`),
  ADD CONSTRAINT `Resource_ibfk_2` FOREIGN KEY (`CategoryID`) REFERENCES `Category` (`CategoryID`);
SET FOREIGN_KEY_CHECKS=1;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
