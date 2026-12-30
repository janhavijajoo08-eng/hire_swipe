CREATE DATABASE IF NOT EXISTS hireswipe CHARACTER SET utf8mb4;
USE hireswipe;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,email VARCHAR(190) UNIQUE,phone VARCHAR(20),password VARCHAR(255),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,deleted TINYINT DEFAULT 0);
CREATE TABLE industries(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),description VARCHAR(255),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,deleted TINYINT DEFAULT 0);
INSERT INTO industries(name) VALUES('Consulting & Strategy'),('Design & Architecture'),('Education & Training'),('Engineering'),('Farming, Animal & Conservation'),('Government & Defence'),('Healthcare & Medical'),('Hospitality & Tourism'),('Human Resources & Recruitment'),('Information & Communication Technology'),('Insurance & Superannuation'),('Legal'),('Manufacturing, Transport & Logistics'),('Marketing & Communications'),('Mining, Resources & Energy'),('Real Estate & Property'),('Retail & Consumer Products'),('Sales');
CREATE TABLE employers(user_id INT PRIMARY KEY,company VARCHAR(255),location VARCHAR(255),lat DECIMAL(10,7),lng DECIMAL(10,7),industry VARCHAR(100),position VARCHAR(255),emp_type VARCHAR(20),salary INT,detail TEXT,picture VARCHAR(80),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,deleted TINYINT DEFAULT 0,FOREIGN KEY(user_id) REFERENCES users(id));
CREATE TABLE seekers(user_id INT PRIMARY KEY,name VARCHAR(255),age INT,location VARCHAR(255),lat DECIMAL(10,7),lng DECIMAL(10,7),nationality VARCHAR(255),qualification VARCHAR(255),tickets TEXT,experience INT,salary INT,emp_type VARCHAR(20),industry TEXT,picture VARCHAR(80),cv VARCHAR(80),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,deleted TINYINT DEFAULT 0,FOREIGN KEY(user_id) REFERENCES users(id));
CREATE TABLE jobs(id INT AUTO_INCREMENT PRIMARY KEY,employer_id INT,title VARCHAR(255),emp_type VARCHAR(20),experience INT,salary INT,location VARCHAR(255),lat DECIMAL(10,7),lng DECIMAL(10,7),job_type VARCHAR(20),workplace VARCHAR(10),description TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,deleted TINYINT DEFAULT 0,FOREIGN KEY(employer_id) REFERENCES employers(user_id));
CREATE TABLE interests(job_id INT,seeker_id INT,seeker_liked TINYINT NULL,employer_liked TINYINT NULL,link VARCHAR(200),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,deleted TINYINT DEFAULT 0,
 PRIMARY KEY(job_id,seeker_id),FOREIGN KEY(job_id) REFERENCES jobs(id),FOREIGN KEY(seeker_id) REFERENCES seekers(user_id));
