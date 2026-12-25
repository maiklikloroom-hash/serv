INSERT INTO `groups` (`name`) VALUES ('Группа 3'), ('Группа 4');

CREATE TABLE IF NOT EXISTS `subjects` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `uspishnist` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT NOT NULL,
    `subject_id` INT NOT NULL,
    `grade` INT NOT NULL
) DEFAULT CHARSET=utf8;
