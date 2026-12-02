CREATE DATABASE IF NOT EXISTS student_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_portal;
CREATE TABLE IF NOT EXISTS students (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  profile_image VARCHAR(255) NOT NULL,
  first_name VARCHAR(80) NOT NULL,
  middle_name VARCHAR(80) DEFAULT NULL,
  last_name VARCHAR(80) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  date_of_birth DATE NOT NULL,
  gender ENUM('Male','Female') NOT NULL,
  phone VARCHAR(30) NOT NULL,
  address TEXT NOT NULL,
  state_of_origin VARCHAR(100) NOT NULL,
  local_government VARCHAR(100) NOT NULL,
  next_of_kin VARCHAR(150) NOT NULL,
  jamb_score SMALLINT UNSIGNED NOT NULL,
  admission_status ENUM('undecided','admitted') NOT NULL DEFAULT 'undecided',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_name (last_name, first_name),
  INDEX idx_status (admission_status),
  INDEX idx_gender_score (gender, jamb_score)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;