-- create database
CREATE DATABASE platinum_helms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE platinum_helms;

-- users/admins
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(200) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- cars / inventory
CREATE TABLE cars (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vin VARCHAR(64) DEFAULT NULL,
  make VARCHAR(100) NOT NULL,
  model VARCHAR(100) NOT NULL,
  year SMALLINT,
  price DECIMAL(12,2) NOT NULL,
  mileage INT DEFAULT 0,
  color VARCHAR(64),
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  is_published TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

-- car images
CREATE TABLE car_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  car_id INT NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  is_primary TINYINT(1) DEFAULT 0,
  FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- financing options
CREATE TABLE financing_options (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150),
  type ENUM('fixed','variable') DEFAULT 'fixed',
  min_term_months INT,
  max_term_months INT,
  apr DECIMAL(5,2),
  description TEXT
) ENGINE=InnoDB;

-- leads (contact, test drive, financing requests)
CREATE TABLE leads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200),
  email VARCHAR(200),
  phone VARCHAR(50),
  lead_type ENUM('contact','test_drive','financing','import') DEFAULT 'contact',
  message TEXT,
  car_id INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- import requests
CREATE TABLE import_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200),
  email VARCHAR(200),
  phone VARCHAR(50),
  origin_country VARCHAR(120),
  vehicle_details TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
