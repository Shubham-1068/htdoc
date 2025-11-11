-- Script to remove all sample data from databases
-- This will keep table structures but remove all test/sample data

-- Clean hit3 database (Third Semester)
USE hit3;

-- Remove sample data but keep admin logins
DELETE FROM `coa`;
DELETE FROM `dbms`;
DELETE FROM `de`;
DELETE FROM `dsa`;
DELETE FROM `ee`;
DELETE FROM `la`;
DELETE FROM `studentfeedback`;
DELETE FROM `syllabus`;

-- Keep only essential admin logins for hit3
DELETE FROM `logininfo`;
INSERT INTO `logininfo` (`user`, `password`) VALUES
('admin', 'admin'),
('adminhod', 'adminhod');

-- Clean hit4 database (Seventh Semester)
USE hit4;

-- Remove all sample data
DELETE FROM `as_subject`;
DELETE FROM `pj_subject`;
DELETE FROM `skd_subject`;
DELETE FROM `ss_subject`;
DELETE FROM `studentfeedback`;
DELETE FROM `syllabus`;

-- Keep only essential admin logins for hit4
DELETE FROM `logininfo`;
INSERT INTO `logininfo` (`user`, `password`) VALUES
('admin', 'admin'),
('adminhod', 'adminhod');

-- Clean hit5 database (Fifth Semester)
USE hit5;

-- Remove all sample data
DELETE FROM `dbms`;
DELETE FROM `coa`;
DELETE FROM `dcn`;
DELETE FROM `daa`;
DELETE FROM `studentfeedback`;
DELETE FROM `syllabus`;

-- Keep only essential admin logins for hit5
DELETE FROM `logininfo`;
INSERT INTO `logininfo` (`user`, `password`) VALUES
('admin', 'admin'),
('adminhod', 'adminhod');

-- Clean hit6 database (Sixth Semester)
USE hit6;

-- Remove all sample data
DELETE FROM `os`;
DELETE FROM `se`;
DELETE FROM `java`;
DELETE FROM `studentfeedback`;
DELETE FROM `syllabus`;

-- Keep only essential admin logins for hit6
DELETE FROM `logininfo`;
INSERT INTO `logininfo` (`user`, `password`) VALUES
('admin', 'admin'),
('adminhod', 'adminhod');

-- Clean vote2real database (Voting System)
USE vote2real;

-- Remove all sample users and votes
DELETE FROM `votes`;
DELETE FROM `users`;

-- Clean login database (Feedback System)
USE login;

-- Remove all sample data but keep admin accounts
DELETE FROM `feedback_responses`;
DELETE FROM `students`;

-- Keep only essential admin logins for feedback system
DELETE FROM `admin_login`;
INSERT INTO `admin_login` (`username`, `password`) VALUES
('admin', MD5('admin123')),
('adminhod', MD5('adminhod123'));

-- Keep feedback categories as they are structural
-- DELETE FROM `feedback_categories`; -- Commented out as these are needed for functionality

-- Reset AUTO_INCREMENT values to start fresh
-- hit3 database
USE hit3;
ALTER TABLE `coa` AUTO_INCREMENT = 1;
ALTER TABLE `dbms` AUTO_INCREMENT = 1;
ALTER TABLE `de` AUTO_INCREMENT = 1;
ALTER TABLE `dsa` AUTO_INCREMENT = 1;
ALTER TABLE `ee` AUTO_INCREMENT = 1;
ALTER TABLE `la` AUTO_INCREMENT = 1;
ALTER TABLE `logininfo` AUTO_INCREMENT = 3;
ALTER TABLE `studentfeedback` AUTO_INCREMENT = 1;
ALTER TABLE `syllabus` AUTO_INCREMENT = 1;

-- hit4 database
USE hit4;
ALTER TABLE `as_subject` AUTO_INCREMENT = 1;
ALTER TABLE `pj_subject` AUTO_INCREMENT = 1;
ALTER TABLE `skd_subject` AUTO_INCREMENT = 1;
ALTER TABLE `ss_subject` AUTO_INCREMENT = 1;
ALTER TABLE `logininfo` AUTO_INCREMENT = 3;
ALTER TABLE `studentfeedback` AUTO_INCREMENT = 1;
ALTER TABLE `syllabus` AUTO_INCREMENT = 1;

-- hit5 database
USE hit5;
ALTER TABLE `dbms` AUTO_INCREMENT = 1;
ALTER TABLE `coa` AUTO_INCREMENT = 1;
ALTER TABLE `dcn` AUTO_INCREMENT = 1;
ALTER TABLE `daa` AUTO_INCREMENT = 1;
ALTER TABLE `logininfo` AUTO_INCREMENT = 3;
ALTER TABLE `studentfeedback` AUTO_INCREMENT = 1;
ALTER TABLE `syllabus` AUTO_INCREMENT = 1;

-- hit6 database
USE hit6;
ALTER TABLE `os` AUTO_INCREMENT = 1;
ALTER TABLE `se` AUTO_INCREMENT = 1;
ALTER TABLE `java` AUTO_INCREMENT = 1;
ALTER TABLE `logininfo` AUTO_INCREMENT = 3;
ALTER TABLE `studentfeedback` AUTO_INCREMENT = 1;
ALTER TABLE `syllabus` AUTO_INCREMENT = 1;

-- vote2real database
USE vote2real;
ALTER TABLE `users` AUTO_INCREMENT = 1;
ALTER TABLE `votes` AUTO_INCREMENT = 1;

-- login database
USE login;
ALTER TABLE `admin_login` AUTO_INCREMENT = 3;
ALTER TABLE `students` AUTO_INCREMENT = 1;
ALTER TABLE `feedback_responses` AUTO_INCREMENT = 1;

-- Display completion message
SELECT 'Sample data cleanup completed successfully!' as Status;
