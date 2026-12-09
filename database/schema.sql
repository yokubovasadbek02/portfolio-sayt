-- Ma'lumotlar bazasini yaratish
CREATE DATABASE IF NOT EXISTS portfolio_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE portfolio_db;

-- 1. Foydalanuvchilar jadvali (3 ta rol: admin, operator, user)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'operator', 'user') NOT NULL DEFAULT 'user',
    phone VARCHAR(20) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Ko'nikmalar jadvali (Predmet jadvali #1)
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    category ENUM('Frontend', 'Backend', 'UI/UX Dizayn', 'Ilova Dizayni', 'Grafik Dizayn', 'Dasturlash tillari') NOT NULL,
    proficiency INT NOT NULL CHECK (proficiency BETWEEN 1 AND 100),
    icon_class VARCHAR(50) DEFAULT 'code',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Xizmatlar jadvali (Predmet jadvali #2)
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL UNIQUE,
    slug VARCHAR(140) NOT NULL UNIQUE,
    short_description VARCHAR(255) NOT NULL,
    full_description TEXT NOT NULL,
    base_price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    delivery_days INT NOT NULL DEFAULT 7,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Portfolio loyihalari jadvali (Asosiy predmet jadvali #3)
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    slug VARCHAR(170) NOT NULL UNIQUE,
    category ENUM('Web Dizayn', 'UI/UX Dizayn', 'Ilova Dizayni', 'Grafik Dizayn', 'Frontend', 'To''liq Web-ilova') NOT NULL,
    summary VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    technologies VARCHAR(200) NOT NULL,
    client_name VARCHAR(100) NULL,
    project_url VARCHAR(255) NULL,
    cover_image VARCHAR(255) DEFAULT 'default-project.png',
    status ENUM('faol', 'arxivlangan') NOT NULL DEFAULT 'faol',
    completed_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_projects_category (category),
    INDEX idx_projects_status (status),
    CONSTRAINT fk_projects_service FOREIGN KEY (service_id)
        REFERENCES services(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Mijoz xizmat so'rovlari jadvali (Asosiy jarayon va Predmet jadvali #4)
CREATE TABLE IF NOT EXISTS client_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_id INT NOT NULL,
    project_id INT NULL, -- Bajarilgach portfolio loyihasi bilan bog'lash uchun
    assigned_to INT NULL, -- So'rovga biriktirilgan operator/admin
    project_title VARCHAR(150) NOT NULL,
    requirements TEXT NOT NULL,
    proposed_budget DECIMAL(10, 2) NULL,
    estimated_price DECIMAL(10, 2) NULL,
    deadline DATE NULL,
    status ENUM('yangi', 'baholanmoqda', 'qabul_qilindi', 'rad_etildi', 'yakunlandi') NOT NULL DEFAULT 'yangi',
    operator_note TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_requests_status (status),
    CONSTRAINT fk_requests_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_requests_service FOREIGN KEY (service_id)
        REFERENCES services(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_requests_project FOREIGN KEY (project_id)
        REFERENCES projects(id) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_requests_operator FOREIGN KEY (assigned_to)
        REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Yuklangan fayllar metama'lumotlari jadvali (Rasm, PDF, Video)
CREATE TABLE IF NOT EXISTS files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    related_type ENUM('project', 'request', 'resume') NOT NULL,
    related_id INT NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    stored_name VARCHAR(255) NOT NULL UNIQUE,
    file_type ENUM('image', 'pdf', 'video') NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    file_size BIGINT UNSIGNED NOT NULL CHECK (file_size > 0),
    uploaded_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_files_related (related_type, related_id),
    CONSTRAINT fk_files_user FOREIGN KEY (uploaded_by)
        REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Mijozlar fikri (Testimonials) jadvali
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    client_role VARCHAR(100) NOT NULL,
    quote TEXT NOT NULL,
    avatar_image VARCHAR(255) NOT NULL DEFAULT 'Ellipse 10.png',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_testimonials_active_order (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Aloqa xabarlari jadvali (Tezkor email va to'liq forma bilan mos)
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(100) NULL,
    sender_email VARCHAR(120) NOT NULL,
    subject VARCHAR(150) NULL DEFAULT 'Sayt orqali murojaat',
    message TEXT NULL,
    email_sent TINYINT(1) NOT NULL DEFAULT 0,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_contact_read (is_read, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
