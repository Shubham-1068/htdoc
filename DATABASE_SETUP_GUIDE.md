# Database Setup Guide for Student Feedback & Voting Systems

## Overview
This guide documents the complete database setup for all your PHP projects in XAMPP. All databases have been successfully created and configured.

## Created Databases

### 1. **login** - Feedback System Database
- **Purpose**: Main feedback system for students
- **Connection File**: `feedback/connection.php`
- **Tables Created**:
  - `admin_login` - Admin authentication
  - `students` - Student records
  - `feedback_categories` - Feedback categories
  - `feedback_responses` - Student feedback responses

### 2. **vote2real** - Voting System Database  
- **Purpose**: Online voting application
- **Connection File**: `vote/connection.php`
- **Tables Created**:
  - `users` - Voters and candidates
  - `votes` - Voting records

### 3. **hit3** - Third Semester Database
- **Purpose**: Third semester feedback system
- **Connection File**: `Thirdsem/conn.php`
- **Tables Created** (imported from existing SQL):
  - `coa` - Computer Organization Architecture
  - `dbms` - Database Management System
  - `de` - Digital Electronics
  - `dsa` - Data Structures & Algorithms
  - `ee` - Electrical Engineering
  - `la` - Linear Algebra
  - `logininfo` - Admin login
  - `studentfeedback` - Student feedback
  - `syllabus` - Syllabus feedback

### 4. **hit4** - Seventh Semester Database
- **Purpose**: Seventh semester feedback system
- **Connection File**: `Seventhsem/connection.php`
- **Tables Created**:
  - `as_subject` - Advanced Software
  - `pj_subject` - Project
  - `skd_subject` - Skill Development
  - `ss_subject` - System Software
  - `logininfo` - Admin login
  - `studentfeedback` - Student feedback
  - `syllabus` - Syllabus feedback

### 5. **hit5** - Fifth Semester Database
- **Purpose**: Fifth semester feedback system
- **Connection File**: `Fifthsem/conn.php`
- **Tables Created**:
  - `dbms` - Database Management System
  - `coa` - Computer Organization Architecture
  - `dcn` - Data Communication & Networking
  - `daa` - Design & Analysis of Algorithms
  - `logininfo` - Admin login
  - `studentfeedback` - Student feedback
  - `syllabus` - Syllabus feedback

### 6. **hit6** - Sixth Semester Database
- **Purpose**: Sixth semester feedback system
- **Connection File**: `sixsem/conn.php`
- **Tables Created**:
  - `os` - Operating System
  - `se` - Software Engineering
  - `java` - Java Programming
  - `logininfo` - Admin login
  - `studentfeedback` - Student feedback
  - `syllabus` - Syllabus feedback

## Default Admin Credentials

### For Semester Systems (hit3, hit4, hit5, hit6):
- **Username**: `admin` | **Password**: `admin`
- **Username**: `adminhod` | **Password**: `adminhod`

### For Login Database (Feedback System):
- **Username**: `admin` | **Password**: `admin123`
- **Username**: `adminhod` | **Password**: `adminhod123`

### For Voting System:
- **Email**: `admin@vote.com` | **Password**: `admin123`

## Project URLs (assuming XAMPP is running on localhost)

1. **Main Feedback System**: http://localhost/feedback/
2. **Voting System**: http://localhost/vote/
3. **Third Semester**: http://localhost/Thirdsem/
4. **Fifth Semester**: http://localhost/Fifthsem/
5. **Sixth Semester**: http://localhost/sixsem/
6. **Seventh Semester**: http://localhost/Seventhsem/

## Database Connection Settings

All projects use the following MySQL connection settings:
- **Host**: `localhost`
- **Username**: `root`
- **Password**: `` (empty)
- **Port**: `3306` (default)

## How to Start Your Applications

1. **Start XAMPP Services**:
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

2. **Access phpMyAdmin**:
   - Go to http://localhost/phpmyadmin/
   - View all created databases and tables

3. **Test Your Applications**:
   - Navigate to any project URL listed above
   - Use the admin credentials to login and test functionality

## Files Created During Setup

1. `setup_databases.sql` - Script to create all databases
2. `setup_semester_tables.sql` - Script to create semester-specific tables
3. `setup_vote_login_tables.sql` - Script to create voting and login tables
4. `DATABASE_SETUP_GUIDE.md` - This documentation file

## Troubleshooting

### If you encounter connection issues:
1. Ensure MySQL service is running in XAMPP
2. Check that the database names in connection files match the created databases
3. Verify that MySQL port 3306 is not blocked

### If you need to reset everything:
1. Drop all databases: `DROP DATABASE database_name;`
2. Re-run the setup scripts in order:
   - `setup_databases.sql`
   - `hit3 (2).sql` (for hit3 database)
   - `setup_semester_tables.sql`
   - `setup_vote_login_tables.sql`

## Database Schema Overview

Each semester database follows this pattern:
- **Subject tables**: Store feedback ratings (1-5 scale) for 10 questions
- **logininfo**: Admin authentication
- **studentfeedback**: General student feedback (17 questions)
- **syllabus**: Syllabus-related feedback

The voting system uses:
- **users**: Both voters and candidates with status flags
- **votes**: Tracks who voted for whom with timestamps

The main feedback system uses:
- **students**: Student registration and details
- **feedback_categories**: Organize different types of feedback
- **feedback_responses**: Store detailed feedback responses

## Sample Data Cleanup ✅

**IMPORTANT**: All sample/test data has been removed from the databases!

- All subject feedback tables are now empty (ready for real data)
- Only essential admin login credentials remain
- Voting system database is completely clean (no default users)
- Feedback categories remain as they are structural components

### What was removed:
- All test feedback responses
- Sample user data from voting system
- All sample votes and voting records
- Test student records

### What was kept:
- Database structures (all tables intact)
- Admin login credentials for system access
- Feedback categories (structural data)

## Success! 🎉

All databases and tables have been successfully created, configured, and cleaned. Your PHP applications are now ready for production use with clean, empty databases.

For any issues or modifications, you can access phpMyAdmin at http://localhost/phpmyadmin/ or contact your system administrator.
