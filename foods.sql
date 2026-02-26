CREATE TABLE foods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150),
    category VARCHAR(50),          -- child / adult / old / student / employee
    type VARCHAR(50),              -- veg / non-veg
    calories INT,
    protein FLOAT,
    fiber FLOAT,
    price INT,
    image VARCHAR(255),
    qr_code VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO foods
(name, category, type, calories, protein, fiber, price, image, qr_code)
VALUES
('Veg Biryani','student','veg',280,7,4,120,'veg_biryani.jpg','VB123'),
('Curd Rice','child','veg',180,4,2,60,'curd_rice.jpg','CR456'),
('Grilled Chicken','employee','non-veg',320,28,1,180,'chicken.jpg','GC789');
