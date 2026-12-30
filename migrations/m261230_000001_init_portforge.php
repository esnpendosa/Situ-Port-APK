<?php

use yii\db\Migration;

/**
 * Initial PortForge schema (MySQL 5.7+ / 8.x, MariaDB 10.3+).
 */
class m261230_000001_init_portforge extends Migration
{
    private string $opts = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

    public function safeUp(): void
    {
        $o = $this->opts;

        $this->execute("CREATE TABLE IF NOT EXISTS {{%settings}} (
            name VARCHAR(64) NOT NULL,
            value TEXT NOT NULL,
            PRIMARY KEY (name)
        ) $o");

        $this->execute("CREATE TABLE IF NOT EXISTS {{%users}} (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            username VARCHAR(64) NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            name VARCHAR(100) NOT NULL DEFAULT '',
            role VARCHAR(20) NOT NULL DEFAULT 'admin',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uniq_users_username (username)
        ) $o");

        $this->execute("CREATE TABLE IF NOT EXISTS {{%genres}} (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(80) NOT NULL,
            slug VARCHAR(80) NOT NULL,
            color VARCHAR(16) NOT NULL DEFAULT '#5b3df5',
            color2 VARCHAR(16) NOT NULL DEFAULT '#ff6a3d',
            icon VARCHAR(32) NOT NULL DEFAULT 'gamepad',
            sort_order INT NOT NULL DEFAULT 0,
            PRIMARY KEY (id),
            UNIQUE KEY uniq_genres_slug (slug)
        ) $o");

        $this->execute("CREATE TABLE IF NOT EXISTS {{%ports}} (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            title VARCHAR(200) NOT NULL,
            slug VARCHAR(200) NOT NULL,
            genre_id INT UNSIGNED NULL,
            edition VARCHAR(20) NOT NULL DEFAULT 'Full',
            version VARCHAR(40) NOT NULL DEFAULT 'v1.0',
            size VARCHAR(40) NOT NULL DEFAULT '',
            android_req VARCHAR(60) NOT NULL DEFAULT 'Android 9+',
            porter VARCHAR(120) NOT NULL DEFAULT '',
            developer VARCHAR(120) NOT NULL DEFAULT '',
            short_desc VARCHAR(500) NOT NULL DEFAULT '',
            description MEDIUMTEXT NULL,
            install_guide TEXT NULL,
            requirements TEXT NULL,
            changelog TEXT NULL,
            tags VARCHAR(255) NOT NULL DEFAULT '',
            cover VARCHAR(255) NOT NULL DEFAULT '',
            screenshots TEXT NULL,
            video_url VARCHAR(255) NOT NULL DEFAULT '',
            status VARCHAR(20) NOT NULL DEFAULT 'published',
            featured TINYINT NOT NULL DEFAULT 0,
            rating_sum INT NOT NULL DEFAULT 0,
            rating_count INT NOT NULL DEFAULT 0,
            views INT NOT NULL DEFAULT 0,
            downloads INT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uniq_ports_slug (slug),
            KEY idx_ports_status (status),
            KEY idx_ports_genre (genre_id),
            KEY idx_ports_created (created_at),
            KEY idx_ports_downloads (downloads),
            CONSTRAINT fk_ports_genre FOREIGN KEY (genre_id) REFERENCES {{%genres}} (id) ON DELETE SET NULL
        ) $o");

        $this->execute("CREATE TABLE IF NOT EXISTS {{%download_links}} (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            port_id INT UNSIGNED NOT NULL,
            label VARCHAR(120) NOT NULL DEFAULT '',
            type VARCHAR(12) NOT NULL DEFAULT 'APK',
            url VARCHAR(500) NOT NULL DEFAULT '#',
            size VARCHAR(40) NOT NULL DEFAULT '',
            version VARCHAR(40) NOT NULL DEFAULT '',
            note VARCHAR(255) NOT NULL DEFAULT '',
            sort_order INT NOT NULL DEFAULT 0,
            clicks INT NOT NULL DEFAULT 0,
            PRIMARY KEY (id),
            KEY idx_links_port (port_id),
            CONSTRAINT fk_links_port FOREIGN KEY (port_id) REFERENCES {{%ports}} (id) ON DELETE CASCADE
        ) $o");

        $this->execute("CREATE TABLE IF NOT EXISTS {{%download_tokens}} (
            token VARCHAR(64) NOT NULL,
            port_id INT UNSIGNED NOT NULL,
            link_id INT UNSIGNED NOT NULL,
            expires_at DATETIME NOT NULL,
            used TINYINT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (token),
            KEY idx_tokens_expires (expires_at)
        ) $o");

        $this->execute("CREATE TABLE IF NOT EXISTS {{%port_ratings}} (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            port_id INT UNSIGNED NOT NULL,
            ip_hash VARCHAR(64) NOT NULL,
            score TINYINT NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uniq_rating_once (port_id, ip_hash),
            CONSTRAINT fk_ratings_port FOREIGN KEY (port_id) REFERENCES {{%ports}} (id) ON DELETE CASCADE
        ) $o");

        $this->execute("CREATE TABLE IF NOT EXISTS {{%comments}} (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            port_id INT UNSIGNED NOT NULL,
            parent_id INT UNSIGNED NULL,
            name VARCHAR(80) NOT NULL DEFAULT 'Anonymous',
            email VARCHAR(120) NOT NULL DEFAULT '',
            type VARCHAR(12) NOT NULL DEFAULT 'comment',
            body TEXT NOT NULL,
            status VARCHAR(12) NOT NULL DEFAULT 'approved',
            ip_hash VARCHAR(64) NOT NULL DEFAULT '',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_comments_port (port_id, status),
            CONSTRAINT fk_comments_port FOREIGN KEY (port_id) REFERENCES {{%ports}} (id) ON DELETE CASCADE
        ) $o");

        $this->execute("CREATE TABLE IF NOT EXISTS {{%ads}} (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(150) NOT NULL,
            slot VARCHAR(40) NOT NULL,
            format VARCHAR(10) NOT NULL DEFAULT 'image',
            html TEXT NULL,
            image VARCHAR(500) NOT NULL DEFAULT '',
            url VARCHAR(500) NOT NULL DEFAULT '#',
            active TINYINT NOT NULL DEFAULT 1,
            impressions INT NOT NULL DEFAULT 0,
            clicks INT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_ads_slot (slot, active)
        ) $o");

        $this->execute("CREATE TABLE IF NOT EXISTS {{%pages}} (
            slug VARCHAR(40) NOT NULL,
            title VARCHAR(150) NOT NULL,
            body MEDIUMTEXT NOT NULL,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (slug)
        ) $o");

        $this->execute("CREATE TABLE IF NOT EXISTS {{%applications}} (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL DEFAULT '',
            email VARCHAR(160) NOT NULL DEFAULT '',
            project VARCHAR(160) NOT NULL DEFAULT '',
            link VARCHAR(300) NOT NULL DEFAULT '',
            message TEXT NULL,
            status VARCHAR(12) NOT NULL DEFAULT 'new',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $o");

        $this->execute("CREATE TABLE IF NOT EXISTS {{%requests}} (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL DEFAULT '',
            email VARCHAR(160) NOT NULL DEFAULT '',
            title VARCHAR(200) NOT NULL DEFAULT '',
            details TEXT NULL,
            status VARCHAR(12) NOT NULL DEFAULT 'new',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $o");

        $this->execute("CREATE TABLE IF NOT EXISTS {{%messages}} (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL DEFAULT '',
            email VARCHAR(160) NOT NULL DEFAULT '',
            subject VARCHAR(200) NOT NULL DEFAULT '',
            body TEXT NULL,
            status VARCHAR(12) NOT NULL DEFAULT 'new',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $o");

        $this->execute("CREATE TABLE IF NOT EXISTS {{%subscribers}} (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            email VARCHAR(160) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uniq_subscribers_email (email)
        ) $o");
    }

    public function safeDown(): void
    {
        foreach (['subscribers', 'messages', 'requests', 'applications', 'pages', 'ads', 'comments', 'port_ratings', 'download_tokens', 'download_links', 'ports', 'genres', 'users', 'settings'] as $t) {
            $this->execute("DROP TABLE IF EXISTS {{%$t}}");
        }
    }
}
