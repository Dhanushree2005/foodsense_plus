CREATE TABLE saved_foods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    food_id INT,
    saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
