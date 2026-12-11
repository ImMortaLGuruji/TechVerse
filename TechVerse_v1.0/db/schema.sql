-- ==============================================================================
-- TechVerse Production Database Schema (MySQL 8.0+ / MariaDB)
-- ==============================================================================
CREATE DATABASE
IF NOT EXISTS techverse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    USE techverse;
    -- 1. Topics / Categories Table
    CREATE TABLE IF NOT EXISTS topics
        (
            id          INT AUTO_INCREMENT PRIMARY KEY,
            name        VARCHAR(80) NOT NULL UNIQUE   ,
            slug        VARCHAR(80) NOT NULL UNIQUE   ,
            description TEXT                          ,
            created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    -- 2. User Accounts Table
    CREATE TABLE IF NOT EXISTS users
        (
            id            INT AUTO_INCREMENT PRIMARY KEY             ,
            name          VARCHAR(120) NOT NULL                      ,
            email         VARCHAR(160) NOT NULL UNIQUE               ,
            password_hash VARCHAR(255) NOT NULL                      ,
            role          VARCHAR(40) NOT NULL DEFAULT 'admin'       ,
            created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            KEY idx_users_email (email)
        )
    ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    -- 3. Articles Table
    CREATE TABLE IF NOT EXISTS articles
        (
            id                INT AUTO_INCREMENT PRIMARY KEY             ,
            topic_id          INT NOT NULL                               ,
            title             VARCHAR(240) NOT NULL                      ,
            slug              VARCHAR(260) NOT NULL UNIQUE               ,
            excerpt           TEXT NOT NULL                              ,
            content           TEXT NOT NULL                              ,
            author            VARCHAR(120) NOT NULL                      ,
            source            VARCHAR(120) NOT NULL DEFAULT 'TechVerse'  ,
            image_url         TEXT                                       ,
            read_time_minutes INT NOT NULL DEFAULT 5                     ,
            published         BOOLEAN NOT NULL DEFAULT TRUE              ,
            published_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            KEY idx_articles_published_at (published_at DESC)            ,
            KEY idx_articles_topic_id (topic_id)                         ,
            KEY idx_articles_title (title)                               ,
            KEY idx_articles_author (author)                             ,
            CONSTRAINT fk_articles_topic FOREIGN KEY (topic_id) REFERENCES topics(id) ON
            DELETE
                RESTRICT ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;