-- users টেবিল
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100),
    mobile VARCHAR(11) UNIQUE NOT NULL,
    bkash_number VARCHAR(11),
    nagad_number VARCHAR(11),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- salami_links টেবিল
CREATE TABLE IF NOT EXISTS salami_links (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    link_code VARCHAR(100) UNIQUE NOT NULL,
    note TEXT,
    bkash_number VARCHAR(11),
    nagad_number VARCHAR(11),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- transactions টেবিল
CREATE TABLE IF NOT EXISTS transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    link_id INT NOT NULL,
    sender_name VARCHAR(100),
    sender_mobile VARCHAR(11) NOT NULL,
    sender_bkash VARCHAR(11),
    sender_nagad VARCHAR(11),
    amount DECIMAL(10,2) NOT NULL,
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (link_id) REFERENCES salami_links(id) ON DELETE CASCADE
);

-- requests টেবিল
CREATE TABLE IF NOT EXISTS requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    requester_name VARCHAR(100),
    requester_mobile VARCHAR(11) NOT NULL,
    target_mobile VARCHAR(11) NOT NULL,
    note TEXT,
    amount DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);