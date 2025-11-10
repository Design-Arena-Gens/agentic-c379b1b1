CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, description, price, image_path) VALUES
('Compostable Hot Cups', 'Double-walled cups crafted from plant-based fibers ideal for hot beverages.', 14.50, '/assets/img/placeholder-product.svg'),
('Recyclable Food Boxes', 'Leak-proof kraft boxes perfect for restaurant takeout and meal prep.', 32.00, '/assets/img/placeholder-product.svg'),
('Reusable Storage Containers', 'Durable BPA-free containers designed for bulk pantry storage.', 24.75, '/assets/img/placeholder-product.svg');
