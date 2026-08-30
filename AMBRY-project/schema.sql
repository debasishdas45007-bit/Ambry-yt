CREATE DATABASE IF NOT EXISTS ambry_db;
USE ambry_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_address TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO products (name, category, price, stock, description, image) VALUES
('Ambry Élan', 'Signature Collection', 89.99, 25, 'A refined blend of amber and vanilla, designed for those who lead with quiet confidence.', 'ambry-elan.jpg'),
('Citrus Horizon', 'Fresh & Citrus', 54.99, 40, 'Bright bergamot and lemon zest layered over a clean musk base.', 'citrus-horizon.jpg'),
('Cedarwood Vale', 'Woody & Musk', 74.99, 18, 'Deep cedar and smoky vetiver for a grounded, evening scent.', 'cedarwood-vale.jpg'),
('Jasmine Hour', 'Floral Notes', 64.99, 30, 'Soft jasmine petals with a whisper of white musk.', 'jasmine-hour.jpg'),
('Obsidian Flame', 'Limited Edition', 129.99, 10, 'A bold, smoky oud reserved for those who want to be remembered.', 'obsidian-flame.jpg'),
('Ambry No. 5', 'Unisex', 69.99, 35, 'A balanced, modern scent designed to suit everyone, every day.', 'ambry-no5.jpg');