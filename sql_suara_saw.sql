-- =============================================
-- STEP 1: SAW Decision Support Table
-- Run this SQL in phpMyAdmin or MySQL CLI
-- =============================================
-- NOTE: Foreign keys omitted because existing tables use MyISAM engine.
-- Referential integrity is enforced at the application (PHP) level.

CREATE TABLE IF NOT EXISTS suara_saw (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voter_npm VARCHAR(50) NOT NULL,
    sesi_id INT NOT NULL,
    kandidat_id INT NOT NULL,
    c1_score TINYINT UNSIGNED NOT NULL COMMENT 'Visi & Misi (Weight: 30%)',
    c2_score TINYINT UNSIGNED NOT NULL COMMENT 'Kepemimpinan (Weight: 25%)',
    c3_score TINYINT UNSIGNED NOT NULL COMMENT 'Integritas (Weight: 20%)',
    c4_score TINYINT UNSIGNED NOT NULL COMMENT 'Komunikasi (Weight: 15%)',
    c5_score TINYINT UNSIGNED NOT NULL COMMENT 'Pengalaman Organisasi (Weight: 10%)',
    final_saw_score DECIMAL(8,4) NOT NULL COMMENT 'Weighted SAW score out of 100',
    waktu_voting DATETIME DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_kandidat (kandidat_id),
    INDEX idx_sesi (sesi_id),
    INDEX idx_voter_sesi (voter_npm, sesi_id)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
