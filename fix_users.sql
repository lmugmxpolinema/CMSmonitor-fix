-- Pilih database
USE cmsmonitor;

-- Hapus tabel yang ada jika perlu
DROP TABLE IF EXISTS users;

-- Buat ulang tabel users
CREATE TABLE users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert user admin baru dengan password yang benar
-- Password: s0t0kudus
INSERT INTO users (username, password) VALUES 
('admin', '$2y$12$khFYwRSqhpwh/xq7wqEBR.uTxsc9tS.w77IITUG5xtC4dvHo57P1q');
