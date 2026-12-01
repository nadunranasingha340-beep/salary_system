CREATE DATABASE salary_db;

USE salary_db;

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emp_id VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    job VARCHAR(100),
    nic VARCHAR(20) NOT NULL UNIQUE,
    phone VARCHAR(15),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE salaries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    month_year DATE NOT NULL,
    basic DECIMAL(10, 2) NOT NULL,
    ot_rate DECIMAL(10, 2) DEFAULT 0,
    ot_hours DECIMAL(5, 2) DEFAULT 0,
    allowances DECIMAL(10, 2) DEFAULT 0,
    epf DECIMAL(10, 2) NOT NULL,
    etf DECIMAL(10, 2) NOT NULL,
    gross DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees (id) ON DELETE CASCADE
);