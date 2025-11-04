-- 1. Create car_categories
CREATE TABLE IF NOT EXISTS car_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  slug VARCHAR(100) DEFAULT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Alter cars table to add category_id and quantity
ALTER TABLE cars
  ADD COLUMN category_id INT DEFAULT NULL AFTER id,
  ADD COLUMN quantity INT DEFAULT 1 AFTER description,
  ADD CONSTRAINT fk_cars_category FOREIGN KEY (category_id) REFERENCES car_categories(id) ON DELETE SET NULL;

-- 3. Create car_inventory_log (optional but useful)
CREATE TABLE IF NOT EXISTS car_inventory_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  car_id INT NOT NULL,
  change_type ENUM('add','remove','sale','adjust') NOT NULL,
  quantity INT NOT NULL,
  remarks TEXT,
  admin_id INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
);
