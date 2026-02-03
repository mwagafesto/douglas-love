
CREATE DATABASE IF NOT EXISTS douglas CHARACTER SET utf8mb4;
USE douglas;

CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 role ENUM('user','admin') DEFAULT 'user',
 name VARCHAR(100),
 age INT,
 country VARCHAR(50),
 profession VARCHAR(100),
 gender ENUM('male','female'),
 preference_gender ENUM('male','female'),
 pref_age_min INT,
 pref_age_max INT,
 pref_country VARCHAR(50),
 phone VARCHAR(20) UNIQUE,
 whatsapp_verified TINYINT DEFAULT 0,
 hiv_status VARCHAR(20),
 mpesa_name VARCHAR(100),
 password VARCHAR(255),
 verified TINYINT DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE photos(
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 path VARCHAR(255),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE payments(
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 method ENUM('mpesa','paypal'),
 amount DECIMAL(10,2),
 reference VARCHAR(100),
 confirmed TINYINT DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id)
);

CREATE TABLE matches(
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 match_id INT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
