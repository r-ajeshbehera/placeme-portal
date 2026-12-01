-- Run this once if you already imported the old placeme_portal.sql
-- (adds the column used to show who received an announcement)
USE placeme_portal;
ALTER TABLE announcements ADD COLUMN sent_to VARCHAR(100) DEFAULT 'All students' AFTER branch;
