-- =====================================================================
-- sample_data.sql  |  OPTIONAL test data so everyone can try the
-- dashboard, filters, contact details and notes straight away.
-- Run AFTER schema.sql:   mysql -u root -p < sample_data.sql
-- Safe to re-run: rows that already exist are skipped, never duplicated.
-- Do not use this as the submitted data: schema.sql alone is the deliverable.
--
-- Extra users (all with the password  Password123):
--   david.wallace@example.com  (Admin)
--   jan.levinson@example.com   (Member)
--   andy.bernard@example.com   (Member)
-- =====================================================================
SET NAMES utf8mb4;
USE dolphin_crm;

INSERT INTO Users (firstname, lastname, password, email, Role, created_at) VALUES
  ('David', 'Wallace', '$2y$10$7lhhB7buqL.PRGGo8791sutVK9hJQkjTDCr1aLRexiU/C04XyKJFi', 'david.wallace@example.com', 'Admin',  '2026-12-01 09:00:00'),
  ('Jan',   'Levinson','$2y$10$7lhhB7buqL.PRGGo8791sutVK9hJQkjTDCr1aLRexiU/C04XyKJFi', 'jan.levinson@example.com',  'Member', '2026-12-02 10:30:00'),
  ('Andy',  'Bernard', '$2y$10$7lhhB7buqL.PRGGo8791sutVK9hJQkjTDCr1aLRexiU/C04XyKJFi', 'andy.bernard@example.com',  'Member', '2026-12-03 11:15:00')
ON DUPLICATE KEY UPDATE email = email;

INSERT INTO Contacts (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
SELECT 'Mr', 'Michael', 'Scott', 'michael.scott@paper.co', '876-999-9999', 'The Paper Company', 'Sales Lead',
       (SELECT id FROM Users WHERE email = 'jan.levinson@example.com'), (SELECT id FROM Users WHERE email = 'david.wallace@example.com'), '2026-12-04 08:00:00', '2026-12-06 13:00:00'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM Contacts WHERE email = 'michael.scott@paper.co');

INSERT INTO Contacts (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
SELECT 'Mr', 'Dwight', 'Schrute', 'dwight.schrute@paper.co', '876-555-0101', 'The Paper Company', 'Support',
       (SELECT id FROM Users WHERE email = 'andy.bernard@example.com'), (SELECT id FROM Users WHERE email = 'admin@project2.com'), '2026-12-04 09:30:00', '2026-12-04 09:30:00'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM Contacts WHERE email = 'dwight.schrute@paper.co');

INSERT INTO Contacts (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
SELECT 'Ms', 'Pam', 'Beesley', 'pam.beesley@dunder.co', '876-555-0102', 'Dunder Mifflin', 'Support',
       (SELECT id FROM Users WHERE email = 'admin@project2.com'), (SELECT id FROM Users WHERE email = 'jan.levinson@example.com'), '2026-12-05 14:10:00', '2026-12-05 14:10:00'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM Contacts WHERE email = 'pam.beesley@dunder.co');

INSERT INTO Contacts (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
SELECT 'Ms', 'Angela', 'Martin', 'angela.martin@vance.co', '876-555-0103', 'Vance Refrigeration', 'Sales Lead',
       (SELECT id FROM Users WHERE email = 'jan.levinson@example.com'), (SELECT id FROM Users WHERE email = 'andy.bernard@example.com'), '2026-12-05 15:45:00', '2026-12-05 15:45:00'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM Contacts WHERE email = 'angela.martin@vance.co');

INSERT INTO Notes (contact_id, comment, created_by, created_at)
SELECT (SELECT id FROM Contacts WHERE email = 'michael.scott@paper.co'), 'Intro call went well. Interested in the premium plan.', (SELECT id FROM Users WHERE email = 'jan.levinson@example.com'), '2026-12-05 10:00:00'
FROM DUAL WHERE NOT EXISTS (
  SELECT 1 FROM Notes WHERE comment = 'Intro call went well. Interested in the premium plan.' AND contact_id = (SELECT id FROM Contacts WHERE email = 'michael.scott@paper.co'));

INSERT INTO Notes (contact_id, comment, created_by, created_at)
SELECT (SELECT id FROM Contacts WHERE email = 'michael.scott@paper.co'), 'Sent pricing by email; follow up on Friday.', (SELECT id FROM Users WHERE email = 'david.wallace@example.com'), '2026-12-06 13:00:00'
FROM DUAL WHERE NOT EXISTS (
  SELECT 1 FROM Notes WHERE comment = 'Sent pricing by email; follow up on Friday.' AND contact_id = (SELECT id FROM Contacts WHERE email = 'michael.scott@paper.co'));

INSERT INTO Notes (contact_id, comment, created_by, created_at)
SELECT (SELECT id FROM Contacts WHERE email = 'pam.beesley@dunder.co'), 'Reported a billing question; resolved on the phone.', (SELECT id FROM Users WHERE email = 'admin@project2.com'), '2026-12-05 16:20:00'
FROM DUAL WHERE NOT EXISTS (
  SELECT 1 FROM Notes WHERE comment = 'Reported a billing question; resolved on the phone.' AND contact_id = (SELECT id FROM Contacts WHERE email = 'pam.beesley@dunder.co'));