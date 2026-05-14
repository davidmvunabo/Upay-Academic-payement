-- =====================================================
-- Table des tokens de réinitialisation de mot de passe
-- =====================================================
CREATE TABLE IF NOT EXISTS password_reset_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    user_type ENUM('etudiant', 'faculte', 'comptabilite', 'admin') NOT NULL,
    user_id INT NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_tokens_email (email),
    INDEX idx_tokens_token (token),
    INDEX idx_tokens_expires (expires_at)
) ENGINE=InnoDB;
