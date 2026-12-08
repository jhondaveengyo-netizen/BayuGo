CREATE DATABASE IF NOT EXISTS bayugo CHARACTER SET utf8mb4;
USE bayugo;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(120) UNIQUE,phone VARCHAR(20),password VARCHAR(255),role ENUM('passenger','driver','admin'),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE passengers(user_id INT PRIMARY KEY,home_barangay INT NULL,FOREIGN KEY(user_id) REFERENCES users(id));
CREATE TABLE drivers(user_id INT PRIMARY KEY,license_no VARCHAR(50),status ENUM('Pending','Verified','Rejected') DEFAULT 'Pending',online TINYINT DEFAULT 0,barangay_id INT NULL,FOREIGN KEY(user_id) REFERENCES users(id));
CREATE TABLE vehicles(id INT AUTO_INCREMENT PRIMARY KEY,driver_id INT,type ENUM('Tricycle','Habal-habal'),plate_no VARCHAR(20),body_no VARCHAR(20),FOREIGN KEY(driver_id) REFERENCES users(id));
CREATE TABLE barangays(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(80) UNIQUE);
CREATE TABLE pickup_locations(id INT AUTO_INCREMENT PRIMARY KEY,barangay_id INT,name VARCHAR(120),FOREIGN KEY(barangay_id) REFERENCES barangays(id));
CREATE TABLE routes(id INT AUTO_INCREMENT PRIMARY KEY,from_b INT,to_b INT,distance_km DECIMAL(5,1),UNIQUE(from_b,to_b));
CREATE TABLE fare_rates(vehicle_type VARCHAR(20) PRIMARY KEY,base_fare DECIMAL(7,2),per_km DECIMAL(7,2),note VARCHAR(120));
CREATE TABLE bookings(id INT AUTO_INCREMENT PRIMARY KEY,passenger_id INT,driver_id INT NULL,vehicle_type VARCHAR(20),pickup_b INT,pickup_loc INT NULL,dest_b INT,dest_loc INT NULL,fare DECIMAL(7,2),status ENUM('Pending','Driver Accepted','Driver Arriving','On Trip','Completed','Cancelled') DEFAULT 'Pending',scheduled_at DATETIME NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE reservations(id INT AUTO_INCREMENT PRIMARY KEY,booking_id INT,scheduled_at DATETIME);
CREATE TABLE payments(id INT AUTO_INCREMENT PRIMARY KEY,booking_id INT,amount DECIMAL(7,2),method VARCHAR(20) DEFAULT 'Cash',paid_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE notifications(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT,message VARCHAR(255),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE ratings(id INT AUTO_INCREMENT PRIMARY KEY,booking_id INT,driver_id INT,stars TINYINT,review VARCHAR(255));
CREATE TABLE complaints(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT,message TEXT,status VARCHAR(20) DEFAULT 'Open',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE safety_reports(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT,type VARCHAR(40),details TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE trip_history(id INT AUTO_INCREMENT PRIMARY KEY,booking_id INT,passenger_id INT,driver_id INT,fare DECIMAL(7,2),completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
-- FICTIONAL PLACEHOLDER RATES: NOT official. Admin must replace with real values.
INSERT INTO fare_rates VALUES('Tricycle',20,8,'DEMO placeholder - not official'),('Habal-habal',30,10,'DEMO placeholder - not official');
-- PARTIAL barangay list. Verify against the official city list and add the rest in Admin > Barangays.
INSERT INTO barangays(name) VALUES('Poblacion'),('Berseba'),('Bucac'),('Cagbas'),('Calaitan'),('Canayugan'),('Charito'),('Claro Cortez'),('Fili'),('Gamao'),('Getsemane'),('Hamogaway'),('Katipunan'),('Mahayag'),('Maygatasan'),('Montivesta'),('Mt. Ararat'),('Mt. Carmel'),('Mt. Olive'),('Noli'),('Ormaca'),('San Agustin'),('San Isidro'),('Santa Irene'),('Taglatawan'),('Verdu'),('Villa Undayon');
-- FICTIONAL demo landmark (edit/replace with real ones)
INSERT INTO pickup_locations(barangay_id,name) VALUES(1,'Demo Landmark - Public Market (fictional entry)');
INSERT INTO routes(from_b,to_b,distance_km) VALUES(1,2,3.5),(2,1,3.5);
