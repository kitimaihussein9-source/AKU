-- Run once if upgrading an existing database
USE aku_equipment;

ALTER TABLE equipment ADD COLUMN lost_at TIMESTAMP NULL DEFAULT NULL;
ALTER TABLE equipment ADD COLUMN lost_notes TEXT NULL;
