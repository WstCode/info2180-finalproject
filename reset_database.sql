-- reset_database.sql  |  DESTRUCTIVE: deletes the whole dolphin_crm
-- database (all users, contacts and notes), then recreate it by running
-- schema.sql again (and sample_data.sql if you want test data).
--   
--   Usage:
--   mysql -u root -p < reset_database.sql
--   mysql -u root -p < schema.sql

DROP DATABASE IF EXISTS dolphin_crm;