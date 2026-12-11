
CREATE DATABASE courier_db;
USE courier_db;

CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
);

INSERT INTO departments (name) VALUES
('Computer Science'),
('Mechanical'),
('Civil'),
('Electronics'),
('Accounts'),
('Examination Cell'),
('Library'),
('Principal Office');

CREATE TABLE couriers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tracking_id VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(120) NOT NULL,
    description TEXT,
    from_dept INT NOT NULL,
    to_dept INT NOT NULL,
    priority ENUM('Normal','Urgent') DEFAULT 'Normal',
    status ENUM('Registered','Dispatched','In Transit','Delivered') DEFAULT 'Registered',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (from_dept) REFERENCES departments(id),
    FOREIGN KEY (to_dept) REFERENCES departments(id)
);

CREATE TABLE status_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    courier_id INT NOT NULL,
    status VARCHAR(20) NOT NULL,
    handled_by VARCHAR(80),
    remark VARCHAR(200),
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (courier_id) REFERENCES couriers(id)
);
