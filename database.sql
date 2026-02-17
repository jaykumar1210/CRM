-- ============================================
-- MULTI-USER CRM DATABASE SCHEMA
-- ============================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `crm_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `crm_system`;

-- ============================================
-- TABLE: roles
-- ============================================
CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: permissions
-- ============================================
CREATE TABLE `permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: users
-- ============================================
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `role_id` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: role_permissions
-- ============================================
CREATE TABLE `role_permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_permission` (`role_id`, `permission_id`),
  CONSTRAINT `rp_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rp_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: companies
-- ============================================
CREATE TABLE `companies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `website` varchar(200) DEFAULT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `zip` varchar(20) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `owner_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `owner_id` (`owner_id`),
  CONSTRAINT `companies_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`),
  CONSTRAINT `companies_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: contacts
-- ============================================
CREATE TABLE `contacts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `zip` varchar(20) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `owner_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  KEY `owner_id` (`owner_id`),
  CONSTRAINT `contacts_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL,
  CONSTRAINT `contacts_ibfk_2` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`),
  CONSTRAINT `contacts_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: deals
-- ============================================
CREATE TABLE `deals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `amount` decimal(15,2) DEFAULT 0.00,
  `stage` enum('lead','qualified','proposal','negotiation','won','lost') DEFAULT 'lead',
  `probability` int(11) DEFAULT 0,
  `expected_close_date` date DEFAULT NULL,
  `contact_id` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `owner_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_id` (`contact_id`),
  KEY `company_id` (`company_id`),
  KEY `owner_id` (`owner_id`),
  CONSTRAINT `deals_ibfk_1` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `deals_ibfk_2` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL,
  CONSTRAINT `deals_ibfk_3` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`),
  CONSTRAINT `deals_ibfk_4` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: tasks
-- ============================================
CREATE TABLE `tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` datetime DEFAULT NULL,
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `status` enum('pending','in_progress','completed','cancelled') DEFAULT 'pending',
  `related_type` enum('contact','company','deal') DEFAULT NULL,
  `related_id` int(11) DEFAULT NULL,
  `assigned_to` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assigned_to` (`assigned_to`),
  CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`),
  CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: notes
-- ============================================
CREATE TABLE `notes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `content` text NOT NULL,
  `related_type` enum('contact','company','deal','task') NOT NULL,
  `related_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `related_idx` (`related_type`,`related_id`),
  CONSTRAINT `notes_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: audit_logs
-- ============================================
CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `table_name` varchar(50) NOT NULL,
  `record_id` int(11) NOT NULL,
  `old_values` text DEFAULT NULL,
  `new_values` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `table_record` (`table_name`,`record_id`),
  CONSTRAINT `audit_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: activity_timeline
-- ============================================
CREATE TABLE `activity_timeline` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `related_type` enum('contact','company','deal','task') NOT NULL,
  `related_id` int(11) NOT NULL,
  `activity_type` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `related_idx` (`related_type`,`related_id`),
  CONSTRAINT `timeline_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERT DEFAULT ROLES
-- ============================================
INSERT INTO `roles` (`id`, `name`, `description`) VALUES
(1, 'admin', 'Full system access and user management'),
(2, 'manager', 'Manage records and view team data'),
(3, 'staff', 'Standard user with limited access');

-- ============================================
-- INSERT DEFAULT PERMISSIONS
-- ============================================
INSERT INTO `permissions` (`id`, `name`, `description`) VALUES
(1, 'view_all_contacts', 'View all contacts'),
(2, 'view_own_contacts', 'View own contacts only'),
(3, 'view_team_contacts', 'View team contacts'),
(4, 'create_contacts', 'Create new contacts'),
(5, 'edit_contacts', 'Edit contacts'),
(6, 'delete_contacts', 'Delete contacts'),
(7, 'view_all_companies', 'View all companies'),
(8, 'view_own_companies', 'View own companies'),
(9, 'view_team_companies', 'View team companies'),
(10, 'create_companies', 'Create new companies'),
(11, 'edit_companies', 'Edit companies'),
(12, 'delete_companies', 'Delete companies'),
(13, 'view_all_deals', 'View all deals'),
(14, 'view_own_deals', 'View own deals'),
(15, 'view_team_deals', 'View team deals'),
(16, 'create_deals', 'Create new deals'),
(17, 'edit_deals', 'Edit deals'),
(18, 'delete_deals', 'Delete deals'),
(19, 'view_all_tasks', 'View all tasks'),
(20, 'view_own_tasks', 'View own tasks'),
(21, 'create_tasks', 'Create new tasks'),
(22, 'edit_tasks', 'Edit tasks'),
(23, 'delete_tasks', 'Delete tasks'),
(24, 'manage_users', 'Create and manage users'),
(25, 'view_audit_logs', 'View audit logs'),
(26, 'manage_settings', 'Manage system settings');

-- Admin Role (Full Access)
INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1,1),(1,4),(1,5),(1,6),(1,7),(1,10),(1,11),(1,12),
(1,13),(1,16),(1,17),(1,18),(1,19),(1,21),(1,22),(1,23),
(1,24),(1,25),(1,26);

-- Manager Role
INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(2,3),(2,4),(2,5),(2,6),(2,9),(2,10),(2,11),(2,12),
(2,15),(2,16),(2,17),(2,18),(2,19),(2,21),(2,22),(2,23);

-- Staff Role
INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(3,2),(3,4),(3,5),(3,8),(3,10),(3,11),(3,14),(3,16),(3,17),(3,20),(3,21),(3,22);

-- ============================================
-- INSERT SAMPLE USERS (password = password123)
-- ============================================
INSERT INTO `users` (`id`,`username`,`email`,`password`,`first_name`,`last_name`,`role_id`,`is_active`) VALUES
(1,'admin','admin@crm.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Admin','User',1,1),
(2,'jsmith','jsmith@crm.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','John','Smith',2,1),
(3,'mjones','mjones@crm.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Mary','Jones',3,1);

-- ============================================
-- INSERT SAMPLE COMPANIES
-- ============================================
INSERT INTO `companies` (`id`,`name`,`email`,`phone`,`website`,`industry`,`city`,`state`,`country`,`owner_id`,`created_by`) VALUES
(1,'Acme Corporation','info@acme.com','555-0100','www.acme.com','Technology','New York','NY','USA',1,1),
(2,'Global Solutions Inc','contact@globalsolutions.com','555-0200','www.globalsolutions.com','Consulting','Los Angeles','CA','USA',2,2),
(3,'Tech Innovators LLC','hello@techinnovators.com','555-0300','www.techinnovators.com','Software','Austin','TX','USA',3,3);

-- ============================================
-- INSERT SAMPLE CONTACTS
-- ============================================
INSERT INTO `contacts` (`id`,`first_name`,`last_name`,`email`,`phone`,`mobile`,`position`,`company_id`,`city`,`state`,`country`,`owner_id`,`created_by`) VALUES
(1,'Robert','Johnson','robert@acme.com','555-0101','555-0102','CEO',1,'New York','NY','USA',1,1),
(2,'Sarah','Williams','sarah@globalsolutions.com','555-0201','555-0202','Director of Sales',2,'Los Angeles','CA','USA',2,2),
(3,'Michael','Brown','michael@techinnovators.com','555-0301','555-0302','VP Engineering',3,'Austin','TX','USA',3,3),
(4,'Emily','Davis','emily@acme.com','555-0103','555-0104','Marketing Manager',1,'New York','NY','USA',1,1);

-- ============================================
-- INSERT SAMPLE DEALS
-- ============================================
INSERT INTO `deals` (`id`,`title`,`amount`,`stage`,`probability`,`expected_close_date`,`contact_id`,`company_id`,`description`,`owner_id`,`created_by`) VALUES
(1,'Enterprise Software License',50000.00,'proposal',60,'2026-03-15',1,1,'Annual enterprise license renewal',1,1),
(2,'Consulting Services Contract',75000.00,'negotiation',80,'2026-02-28',2,2,'Q1 2026 consulting engagement',2,2),
(3,'Cloud Migration Project',120000.00,'qualified',40,'2026-04-30',3,3,'Complete cloud infrastructure migration',3,3);

-- ============================================
-- INSERT SAMPLE TASKS
-- ============================================
INSERT INTO `tasks` (`id`,`title`,`description`,`due_date`,`priority`,`status`,`related_type`,`related_id`,`assigned_to`,`created_by`) VALUES
(1,'Follow up with Acme Corp','Send proposal and schedule demo','2026-02-20 14:00:00','high','pending','deal',1,1,1),
(2,'Prepare contract for Global Solutions','Draft and review consulting contract','2026-02-18 10:00:00','urgent','in_progress','deal',2,2,2),
(3,'Schedule discovery call','Initial discovery call with Tech Innovators','2026-02-22 15:00:00','medium','pending','deal',3,3,3);

-- ============================================
-- INSERT SAMPLE NOTES
-- ============================================
INSERT INTO `notes` (`content`,`related_type`,`related_id`,`created_by`) VALUES
('Initial meeting went very well. Client interested in enterprise package.','contact',1,1),
('Need to follow up on pricing. Waiting for budget approval.','deal',2,2),
('Technical requirements gathered. Ready to prepare proposal.','company',3,3);

-- ============================================
-- INSERT SAMPLE ACTIVITY TIMELINE
-- ============================================
INSERT INTO `activity_timeline` (`related_type`,`related_id`,`activity_type`,`description`,`user_id`) VALUES
('contact',1,'created','Contact created',1),
('contact',1,'email_sent','Sent introductory email',1),
('deal',1,'created','Deal created',1),
('deal',1,'stage_changed','Stage changed from lead to proposal',1),
('company',2,'created','Company created',2),
('deal',2,'created','Deal created',2);
