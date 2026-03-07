-- Run this if your DB was created before is_active was added.
-- In phpMyAdmin: open abhinavmep_db, SQL tab, paste and run.
-- If you get "Duplicate column name 'is_active'", that table already has it; run the other lines only.

USE abhinavmep_db;

ALTER TABLE users    ADD COLUMN is_active tinyint DEFAULT 1 AFTER updated_date;
ALTER TABLE users    ADD KEY is_active (is_active);

ALTER TABLE contacts ADD COLUMN is_active tinyint DEFAULT 1 AFTER updated_at;
ALTER TABLE contacts ADD KEY is_active (is_active);

ALTER TABLE quotes   ADD COLUMN is_active tinyint DEFAULT 1 AFTER updated_at;
ALTER TABLE quotes   ADD KEY is_active (is_active);
