
-- Dolphin CRM  |  INFO2180 Final Project  |  schema.sql
-- Creates the dolphin_crm database, the Users / Contacts / Notes tables
-- and the required administrator account.
--
-- Safe to run more than once: it never drops anything and it never
-- duplicates the admin user. (To wipe everything, use reset_database.sql.)
--
-- Run it with ONE of:
--   mysql -u root -p < schema.sql
--   phpMyAdmin -> Import -> choose this file -> Go
--
-- Works on MySQL 5.7+ / 8.x and MariaDB 10.3+.
-- Deliberately plain SQL: no DELIMITER, stored procedures or triggers, so
-- it imports cleanly in every tool.

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS dolphin_crm
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE dolphin_crm;

-- ---------------------------------------------------------------------
-- Users
--   Role is 'Admin' or 'Member'.  password holds a password_hash() value.

CREATE TABLE IF NOT EXISTS Users (
    id INT NOT NULL AUTO_INCREMENT,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    Role VARCHAR(20) NOT NULL DEFAULT 'Member',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------------------
-- Contacts
--   title     : Mr, Mrs, Ms, Dr or Prof
--   type      : 'Sales Lead' or 'Support'
--   assigned_to / created_by : Users.id
--   updated_at refreshes itself on any UPDATE of the row, and you may
--   also set it explicitly (e.g. when a note is added).

CREATE TABLE IF NOT EXISTS Contacts (
    id INT NOT NULL AUTO_INCREMENT,
    title VARCHAR(10) NOT NULL DEFAULT '',
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telephone VARCHAR(20) NOT NULL DEFAULT '',
    company VARCHAR(255) NOT NULL DEFAULT '',
    type VARCHAR(20) NOT NULL DEFAULT 'Sales Lead',
    assigned_to INT NOT NULL,
    created_by INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_contcts_type (type),
    KEY idx_contcts_assigned_to (assigned_to),
    KEY idx_contcts_type_created_by (created_by),
    CONSTRAINT fk_contacts_assigned_to FOREIGN KEY (assigned_to) REFERENCES Users (id) 
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_contacts_created_by FOREIGN KEY (created_by) REFERENCES Users (id) 
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------------------
-- Notes
--   contact_id : Contacts.id   (notes are removed if their contact is)
--   created_by : Users.id

CREATE TABLE IF NOT EXISTS Notes (
    id INT NOT NULL AUTO_INCREMENT,
    contact_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_by INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_notes_contact_id (contact_id),
    KEY idx_notes_created_by (created_by),
    CONSTRAINT fk_notes_contact_id FOREIGN KEY (contact_id) REFERENCES Contacts (id) 
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_notes_created_by FOREIGN KEY (created_by) REFERENCES Users (id) 
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
=======

CREATE DATABASE IF NOT EXISTS dolphin_crm;

USE dolphin_crm;

-- USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    role VARCHAR(20) NOT NULL DEFAULT 'Member',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- CONTACTS TABLE
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(20),
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(150),
    telephone VARCHAR(30),
    company VARCHAR(150),
    type VARCHAR(30) NOT NULL DEFAULT 'Sales Lead',
    assigned_to INT,
    created_by INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (assigned_to) REFERENCES users(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);



