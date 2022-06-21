<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220621082052 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE blog_article (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, blog_article_status_id INTEGER NOT NULL, title VARCHAR(255) NOT NULL, content VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, image_name VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE INDEX IDX_EECCB3E5F8DF14FF ON blog_article (blog_article_status_id)');
        $this->addSql('CREATE TABLE blog_article_blog_category (blog_article_id INTEGER NOT NULL, blog_category_id INTEGER NOT NULL, PRIMARY KEY(blog_article_id, blog_category_id))');
        $this->addSql('CREATE INDEX IDX_6C78CAA89452A475 ON blog_article_blog_category (blog_article_id)');
        $this->addSql('CREATE INDEX IDX_6C78CAA8CB76011C ON blog_article_blog_category (blog_category_id)');
        $this->addSql('CREATE TABLE blog_article_user (blog_article_id INTEGER NOT NULL, user_id INTEGER NOT NULL, PRIMARY KEY(blog_article_id, user_id))');
        $this->addSql('CREATE INDEX IDX_670DBECF9452A475 ON blog_article_user (blog_article_id)');
        $this->addSql('CREATE INDEX IDX_670DBECFA76ED395 ON blog_article_user (user_id)');
        $this->addSql('CREATE TABLE blog_article_comment (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, author_id INTEGER NOT NULL, content CLOB NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL)');
        $this->addSql('CREATE INDEX IDX_CB5F6A58F675F31B ON blog_article_comment (author_id)');
        $this->addSql('CREATE TABLE blog_article_status (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, label VARCHAR(255) NOT NULL, internal_name VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE TABLE blog_category (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, udpated_at DATETIME NOT NULL)');
        $this->addSql('CREATE TABLE reset_password_request (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, selector VARCHAR(20) NOT NULL, hashed_token VARCHAR(100) NOT NULL, requested_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
        , expires_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
        )');
        $this->addSql('CREATE INDEX IDX_7CE748AA76ED395 ON reset_password_request (user_id)');
        $this->addSql('CREATE TABLE "user" (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, username VARCHAR(180) NOT NULL, email VARCHAR(255) NOT NULL, roles CLOB NOT NULL --(DC2Type:json)
        , password VARCHAR(255) NOT NULL, is_verified BOOLEAN NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D649F85E0677 ON "user" (username)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D649E7927C74 ON "user" (email)');
        $this->addSql('CREATE TABLE user_profile (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, biography CLOB DEFAULT NULL, url VARCHAR(255) DEFAULT NULL, avatar_name VARCHAR(255) DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D95AB405A76ED395 ON user_profile (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE blog_article');
        $this->addSql('DROP TABLE blog_article_blog_category');
        $this->addSql('DROP TABLE blog_article_user');
        $this->addSql('DROP TABLE blog_article_comment');
        $this->addSql('DROP TABLE blog_article_status');
        $this->addSql('DROP TABLE blog_category');
        $this->addSql('DROP TABLE reset_password_request');
        $this->addSql('DROP TABLE "user"');
        $this->addSql('DROP TABLE user_profile');
    }
}
