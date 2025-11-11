-- Verification script to check that sample data has been removed
-- Shows record counts for all tables after cleanup

-- Check hit3 database
USE hit3;
SELECT 'hit3 Database - Record Counts' as Info;
SELECT 'coa' as Table_Name, COUNT(*) as Record_Count FROM coa
UNION ALL
SELECT 'dbms', COUNT(*) FROM dbms
UNION ALL
SELECT 'de', COUNT(*) FROM de
UNION ALL
SELECT 'dsa', COUNT(*) FROM dsa
UNION ALL
SELECT 'ee', COUNT(*) FROM ee
UNION ALL
SELECT 'la', COUNT(*) FROM la
UNION ALL
SELECT 'logininfo', COUNT(*) FROM logininfo
UNION ALL
SELECT 'studentfeedback', COUNT(*) FROM studentfeedback
UNION ALL
SELECT 'syllabus', COUNT(*) FROM syllabus;

-- Check hit4 database
USE hit4;
SELECT 'hit4 Database - Record Counts' as Info;
SELECT 'as_subject' as Table_Name, COUNT(*) as Record_Count FROM as_subject
UNION ALL
SELECT 'pj_subject', COUNT(*) FROM pj_subject
UNION ALL
SELECT 'skd_subject', COUNT(*) FROM skd_subject
UNION ALL
SELECT 'ss_subject', COUNT(*) FROM ss_subject
UNION ALL
SELECT 'logininfo', COUNT(*) FROM logininfo
UNION ALL
SELECT 'studentfeedback', COUNT(*) FROM studentfeedback
UNION ALL
SELECT 'syllabus', COUNT(*) FROM syllabus;

-- Check hit5 database
USE hit5;
SELECT 'hit5 Database - Record Counts' as Info;
SELECT 'dbms' as Table_Name, COUNT(*) as Record_Count FROM dbms
UNION ALL
SELECT 'coa', COUNT(*) FROM coa
UNION ALL
SELECT 'dcn', COUNT(*) FROM dcn
UNION ALL
SELECT 'daa', COUNT(*) FROM daa
UNION ALL
SELECT 'logininfo', COUNT(*) FROM logininfo
UNION ALL
SELECT 'studentfeedback', COUNT(*) FROM studentfeedback
UNION ALL
SELECT 'syllabus', COUNT(*) FROM syllabus;

-- Check hit6 database
USE hit6;
SELECT 'hit6 Database - Record Counts' as Info;
SELECT 'os' as Table_Name, COUNT(*) as Record_Count FROM os
UNION ALL
SELECT 'se', COUNT(*) FROM se
UNION ALL
SELECT 'java', COUNT(*) FROM java
UNION ALL
SELECT 'logininfo', COUNT(*) FROM logininfo
UNION ALL
SELECT 'studentfeedback', COUNT(*) FROM studentfeedback
UNION ALL
SELECT 'syllabus', COUNT(*) FROM syllabus;

-- Check vote2real database
USE vote2real;
SELECT 'vote2real Database - Record Counts' as Info;
SELECT 'users' as Table_Name, COUNT(*) as Record_Count FROM users
UNION ALL
SELECT 'votes', COUNT(*) FROM votes;

-- Check login database
USE login;
SELECT 'login Database - Record Counts' as Info;
SELECT 'admin_login' as Table_Name, COUNT(*) as Record_Count FROM admin_login
UNION ALL
SELECT 'students', COUNT(*) FROM students
UNION ALL
SELECT 'feedback_categories', COUNT(*) FROM feedback_categories
UNION ALL
SELECT 'feedback_responses', COUNT(*) FROM feedback_responses;
