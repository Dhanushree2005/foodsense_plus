CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    age INT,
    age_group VARCHAR(50),
    gender VARCHAR(20),
    food_preference VARCHAR(50),
    health_issue VARCHAR(100),
    income_level VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
