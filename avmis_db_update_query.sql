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
