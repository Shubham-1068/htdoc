-- Setup script for all project databases
-- Created for student feedback and semester management systems

-- Create database for feedback system
CREATE DATABASE IF NOT EXISTS `login` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Create database for voting system  
CREATE DATABASE IF NOT EXISTS `vote2real` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Create database for third semester
CREATE DATABASE IF NOT EXISTS `hit3` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Create database for fourth/seventh semester
CREATE DATABASE IF NOT EXISTS `hit4` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Create database for fifth semester
CREATE DATABASE IF NOT EXISTS `hit5` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Create database for sixth semester
CREATE DATABASE IF NOT EXISTS `hit6` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Display created databases
SHOW DATABASES;
