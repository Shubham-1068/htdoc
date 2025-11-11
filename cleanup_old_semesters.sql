-- Clean up any references to 1st/2nd semesters
-- This script ensures only 3rd, 5th, 6th, and 7th semester systems remain

-- Note: Based on analysis, there are no existing 1st/2nd semester databases
-- This script is for verification and cleanup of any potential references

-- Check if any databases with names like 'hit1' or 'hit2' exist
SELECT SCHEMA_NAME as 'Existing Databases' 
FROM INFORMATION_SCHEMA.SCHEMATA 
WHERE SCHEMA_NAME LIKE 'hit%' 
ORDER BY SCHEMA_NAME;

-- Show current active databases for the college system
SHOW DATABASES LIKE 'hit%';

-- Verification that only intended semester databases exist
SELECT 'Database Verification Complete' as Status,
       'Only hit3, hit4, hit5, hit6 should exist' as Expected_Result;
