CREATE TABLE IF NOT EXISTS gemeente_content (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    content_type ENUM('news', 'service', 'project', 'job', 'contact') NOT NULL,
    title_nl VARCHAR(255) NOT NULL,
    body_nl TEXT NOT NULL,
    topic_nl VARCHAR(120) NOT NULL DEFAULT '',
    audience_nl VARCHAR(120) NOT NULL DEFAULT '',
    title_en VARCHAR(255) NOT NULL,
    body_en TEXT NOT NULL,
    topic_en VARCHAR(120) NOT NULL DEFAULT '',
    audience_en VARCHAR(120) NOT NULL DEFAULT '',
    status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    published_at DATE NULL,
    image_data MEDIUMBLOB NULL,
    image_mime VARCHAR(50) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_gemeente_content_listing (content_type, status, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS gemeente_requests (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    request_type ENUM('report', 'appointment') NOT NULL,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    location VARCHAR(255) NULL,
    preferred_date DATE NULL,
    status ENUM('new', 'in_progress', 'completed') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_gemeente_requests_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS gemeente_staff (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'editor') NOT NULL DEFAULT 'editor',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_gemeente_staff_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
