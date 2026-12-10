CREATE DATABASE IF NOT EXISTS vulnshop CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

CREATE USER IF NOT EXISTS 'vulnshop'@'localhost' IDENTIFIED BY 'vulnshop';
GRANT SELECT, INSERT, UPDATE, DELETE ON vulnshop.* TO 'vulnshop'@'localhost';
FLUSH PRIVILEGES;

USE vulnshop;

CREATE TABLE IF NOT EXISTS users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(50)  NOT NULL UNIQUE,
  password   VARCHAR(64)  NOT NULL,          -- md5 sin sal
  email      VARCHAR(120) NOT NULL,
  role       ENUM('user','admin') DEFAULT 'user',
  api_token  VARCHAR(64)  DEFAULT NULL,
  reset_code VARCHAR(8)   DEFAULT NULL,
  bio        TEXT,
  balance    DECIMAL(10,2) DEFAULT 100.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(120) NOT NULL,
  description TEXT,
  price       DECIMAL(10,2) NOT NULL,
  stock       INT DEFAULT 10,
  image_color VARCHAR(20) DEFAULT '#8b5cf6'
);

CREATE TABLE IF NOT EXISTS comments (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  user_id    INT DEFAULT NULL,
  author     VARCHAR(60),
  body       TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT,
  total      DECIMAL(10,2),
  note       VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  order_id   INT,
  product_id INT,
  qty        INT,
  price      DECIMAL(10,2)
);

CREATE TABLE IF NOT EXISTS login_log (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60),
  ip       VARCHAR(64),
  ok       TINYINT(1),
  ts       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
