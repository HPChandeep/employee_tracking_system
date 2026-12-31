-- Database: employee_tracker
-- Import in phpMyAdmin (Import tab), or just open the site: it runs this automatically.
CREATE DATABASE IF NOT EXISTS employee_tracker CHARACTER SET utf8mb4;
USE employee_tracker;

CREATE TABLE IF NOT EXISTS departments(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) UNIQUE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS projects(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  dept_id INT NOT NULL,
  FOREIGN KEY(dept_id) REFERENCES departments(id)
) ENGINE=InnoDB;

-- role is employee, admin or super
CREATE TABLE IF NOT EXISTS users(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) UNIQUE NOT NULL,
  pass VARCHAR(255) NOT NULL,
  role VARCHAR(10) NOT NULL,
  dept_id INT NULL,
  project_id INT NULL,
  FOREIGN KEY(dept_id) REFERENCES departments(id),
  FOREIGN KEY(project_id) REFERENCES projects(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tasks(
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title TEXT NOT NULL,
  day DATE NOT NULL,
  status VARCHAR(10) NOT NULL DEFAULT 'pending',
  FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS extras(
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title TEXT NOT NULL,
  day DATE NOT NULL,
  start VARCHAR(5) NOT NULL,
  finish VARCHAR(5) NOT NULL,
  FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- active and rest are seconds per day
CREATE TABLE IF NOT EXISTS time_log(
  user_id INT NOT NULL,
  day DATE NOT NULL,
  active INT NOT NULL DEFAULT 0,
  rest INT NOT NULL DEFAULT 0,
  last INT NULL,
  PRIMARY KEY(user_id, day),
  FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
