CREATE DATABASE IF NOT EXISTS f1_ticket_booking
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE f1_ticket_booking;

CREATE TABLE IF NOT EXISTS tickets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_name VARCHAR(120) NOT NULL UNIQUE,
  category ENUM('VIP', 'Grandstand', 'General Admission') NOT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  available INT NOT NULL DEFAULT 0,
  event_date DATE NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(40) NULL,
  country VARCHAR(80) NULL,
  membership ENUM('Regular', 'VIP', 'Loyalty') NOT NULL DEFAULT 'Regular',
  notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_code VARCHAR(40) NOT NULL UNIQUE,
  customer_id INT NULL,
  ticket_id INT NULL,
  customer_email VARCHAR(160) NOT NULL,
  ticket_type VARCHAR(80) NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  total_price DECIMAL(12,2) NOT NULL DEFAULT 0,
  status ENUM('Pending', 'Processing', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending',
  order_date DATE NOT NULL,
  order_notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
  CONSTRAINT fk_orders_ticket FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE SET NULL
);

INSERT INTO tickets (ticket_name, category, price, available, event_date, description) VALUES
('VIP Weekend Monaco GP', 'VIP', 18500000, 40, '2026-05-24', 'Akses lounge, pit lane walk, dan race weekend penuh.'),
('Grandstand Silverstone', 'Grandstand', 7200000, 120, '2026-07-05', 'Kursi grandstand utama dengan view start finish.'),
('General Admission Singapore', 'General Admission', 3200000, 250, '2026-09-20', 'Akses area festival dan viewing zone pilihan.'),
('Grandstand Suzuka', 'Grandstand', 6400000, 95, '2026-04-05', 'Paket tribun tikungan cepat Suzuka.')
ON DUPLICATE KEY UPDATE ticket_name = VALUES(ticket_name);

INSERT INTO customers (name, email, phone, country, membership, notes) VALUES
('Andi Wijaya', 'andi@example.com', '081234567890', 'Indonesia', 'VIP', 'Prioritas event Asia.'),
('Sarah Tan', 'sarah@example.com', '081298765432', 'Singapore', 'Loyalty', 'Sering membeli paket weekend.'),
('Budi Santoso', 'budi@example.com', '082111223344', 'Indonesia', 'Regular', 'Minat grandstand.'),
('Maya Putri', 'maya@example.com', '085677889900', 'Indonesia', 'VIP', 'Butuh invoice perusahaan.')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO orders (order_code, customer_email, ticket_type, quantity, total_price, status, order_date, order_notes) VALUES
('ORD-1001', 'andi@example.com', 'VIP Weekend Monaco GP', 2, 37000000, 'Completed', '2026-04-21', 'Dikirim via email.'),
('ORD-1002', 'sarah@example.com', 'Grandstand Silverstone', 4, 28800000, 'Processing', '2026-04-22', 'Menunggu pembayaran final.'),
('ORD-1003', 'budi@example.com', 'General Admission Singapore', 3, 9600000, 'Pending', '2026-04-23', 'Verifikasi identitas.'),
('ORD-1004', 'maya@example.com', 'Grandstand Suzuka', 1, 6400000, 'Cancelled', '2026-04-24', 'Dibatalkan pembeli.')
ON DUPLICATE KEY UPDATE status = VALUES(status);
