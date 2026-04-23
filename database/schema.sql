CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password TEXT NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tracking VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) DEFAULT NULL,
    country VARCHAR(60) DEFAULT NULL,
    region VARCHAR(60) DEFAULT NULL,
    state_province VARCHAR(60) DEFAULT NULL,
    city VARCHAR(60) DEFAULT NULL,
    street_address VARCHAR(255) DEFAULT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL
);

INSERT INTO users (name, email, password, role)
VALUES
('Admin User', 'admin@example.com', '$2y$10$RZqNp4A/1RpcEdvZxciDuOQhzOjhb4rw6ytlE86Ho48AyoB.wThIa', 'admin'),
('Staff User', 'staff@example.com', '$2y$10$RZqNp4A/1RpcEdvZxciDuOQhzOjhb4rw6ytlE86Ho48AyoB.wThIa', 'staff');
