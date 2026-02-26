CREATE TABLE diet_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    food_id INT,
    day DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
