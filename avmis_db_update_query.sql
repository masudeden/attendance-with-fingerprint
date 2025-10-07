ALTER TABLE `attendance`
ADD COLUMN `type` VARCHAR(50) NULL DEFAULT NULL AFTER `remarks`;

RENAME TABLE `ks_content` TO `content`;
RENAME TABLE `ks_menu` TO `menu`;
RENAME TABLE `ks_menu_type` TO `menu_type`;
RENAME TABLE `ks_slider` TO `slider`;
CREATE TABLE `attendance` (
	`id` INT NOT NULL AUTO_INCREMENT,
	`member_id` INT NOT NULL,
	`attendance_date` DATE NOT NULL,
	`in_time` TIME NULL DEFAULT NULL,
	`out_time` TIME NULL DEFAULT NULL,
	`status` ENUM('present','absent','leave') NOT NULL DEFAULT 'present' COLLATE 'utf8mb4_unicode_ci',
	`device_type` ENUM('mobile_app','external_device') NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`remarks` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `FK_attendance_members` (`member_id`) USING BTREE,
	CONSTRAINT `FK_attendance_members` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON UPDATE CASCADE ON DELETE CASCADE
)
COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB AUTO_INCREMENT=4;


ALTER TABLE `members`
	CHANGE COLUMN `ansar_id` `ansar_id` INT NULL AFTER `id`,
	CHANGE COLUMN `vdp_id` `vdp_id` INT NULL DEFAULT NULL AFTER `ansar_id`,
	ADD COLUMN `created_at` DATETIME NULL DEFAULT NULL AFTER `status`,
	ADD COLUMN `created_by` INT NULL DEFAULT NULL AFTER `created_at`,
	ADD COLUMN `updated_at` DATETIME NULL DEFAULT NULL AFTER `created_by`,
	ADD COLUMN `updated_by` INT NULL DEFAULT NULL AFTER `updated_at`,
	DROP COLUMN `created_at`,
	DROP COLUMN `updated_at`;
ALTER TABLE `members`
	DROP COLUMN `project_id`;

ALTER TABLE `guards`
	CHANGE COLUMN `created_at` `created_at` TIMESTAMP NULL DEFAULT NULL AFTER `withdrew_date`,
	CHANGE COLUMN `updated_at` `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;
ALTER TABLE `guards`
	ADD COLUMN `created_by` INT NULL DEFAULT NULL AFTER `created_at`,
	CHANGE COLUMN `updated_at` `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER `created_by`,
	ADD COLUMN `updated_by` INT NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `guards`
	CHANGE COLUMN `status` `status` TINYINT(1) NULL DEFAULT '0' COMMENT '\'1\' = Active, \'0\' = Inactive' AFTER `contact_no`;

ALTER TABLE `guards`
	ADD COLUMN `project_id` INT NOT NULL AFTER `upazila_id`;

UPDATE guards SET project_id = 1;

ALTER TABLE `guards`
	ADD COLUMN `created_by` INT NULL AFTER `is_payable`,
	ADD COLUMN `updated_by` INT NULL AFTER `created_by`;

ALTER TABLE `guards`
	CHANGE COLUMN `is_payable` `is_payable` TINYINT NULL DEFAULT '1' AFTER `updated_by`;

ALTER TABLE `guards`
	ADD COLUMN `project_id` INT NULL DEFAULT NULL AFTER `guard_name`;

ALTER TABLE `assign_device_to_guard`
	CHANGE COLUMN `guard_id` `guard_api_parent_key` VARCHAR(255) NOT NULL DEFAULT '' AFTER `id`,
	DROP INDEX `FK_assign_device_to_guard_guards`,
	ADD INDEX `FK_assign_device_to_guard_guards` (`guard_api_parent_key`) USING BTREE,
	ADD INDEX `guard_api_parent_key` (`guard_api_parent_key`),
	DROP FOREIGN KEY `FK_assign_device_to_guard_guards`;
	
ALTER TABLE `guard_to_cmdr`
	CHANGE COLUMN `guard_id` `guard_api_parent_key` VARCHAR(255) NOT NULL DEFAULT '' AFTER `id`,
	DROP INDEX `FK_guard_to_cmdr_guards`,
	ADD INDEX `guard_api_parent_key` (`guard_api_parent_key`),
	DROP FOREIGN KEY `FK_guard_to_cmdr_guards`;

