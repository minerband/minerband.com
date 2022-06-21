<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220621100300 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX IDX_B70C48FEA76ED395');
        $this->addSql('DROP INDEX IDX_B70C48FEBBEB6CF7');
        $this->addSql('DROP INDEX IDX_B70C48FE84BBDA7');
        $this->addSql('CREATE TEMPORARY TABLE __temp__benchmark AS SELECT id, user_id, algorithm_id, coin_id, hash, created_at FROM benchmark');
        $this->addSql('DROP TABLE benchmark');
        $this->addSql('CREATE TABLE benchmark (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER DEFAULT NULL, algorithm_id INTEGER NOT NULL, coin_id INTEGER NOT NULL, hash VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, CONSTRAINT FK_B70C48FEA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_B70C48FEBBEB6CF7 FOREIGN KEY (algorithm_id) REFERENCES algorithm (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_B70C48FE84BBDA7 FOREIGN KEY (coin_id) REFERENCES coin (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO benchmark (id, user_id, algorithm_id, coin_id, hash, created_at) SELECT id, user_id, algorithm_id, coin_id, hash, created_at FROM __temp__benchmark');
        $this->addSql('DROP TABLE __temp__benchmark');
        $this->addSql('CREATE INDEX IDX_B70C48FEA76ED395 ON benchmark (user_id)');
        $this->addSql('CREATE INDEX IDX_B70C48FEBBEB6CF7 ON benchmark (algorithm_id)');
        $this->addSql('CREATE INDEX IDX_B70C48FE84BBDA7 ON benchmark (coin_id)');
        $this->addSql('DROP INDEX IDX_DDD0791EE80D127B');
        $this->addSql('DROP INDEX IDX_DDD0791EE2ABAFFF');
        $this->addSql('CREATE TEMPORARY TABLE __temp__benchmark_component AS SELECT benchmark_id, component_id FROM benchmark_component');
        $this->addSql('DROP TABLE benchmark_component');
        $this->addSql('CREATE TABLE benchmark_component (benchmark_id INTEGER NOT NULL, component_id INTEGER NOT NULL, PRIMARY KEY(benchmark_id, component_id), CONSTRAINT FK_DDD0791EE80D127B FOREIGN KEY (benchmark_id) REFERENCES benchmark (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_DDD0791EE2ABAFFF FOREIGN KEY (component_id) REFERENCES component (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO benchmark_component (benchmark_id, component_id) SELECT benchmark_id, component_id FROM __temp__benchmark_component');
        $this->addSql('DROP TABLE __temp__benchmark_component');
        $this->addSql('CREATE INDEX IDX_DDD0791EE80D127B ON benchmark_component (benchmark_id)');
        $this->addSql('CREATE INDEX IDX_DDD0791EE2ABAFFF ON benchmark_component (component_id)');
        $this->addSql('DROP INDEX IDX_EECCB3E5F8DF14FF');
        $this->addSql('CREATE TEMPORARY TABLE __temp__blog_article AS SELECT id, blog_article_status_id, title, content, created_at, updated_at, image_name FROM blog_article');
        $this->addSql('DROP TABLE blog_article');
        $this->addSql('CREATE TABLE blog_article (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, blog_article_status_id INTEGER NOT NULL, title VARCHAR(255) NOT NULL, content VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, image_name VARCHAR(255) NOT NULL, CONSTRAINT FK_EECCB3E5F8DF14FF FOREIGN KEY (blog_article_status_id) REFERENCES blog_article_status (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO blog_article (id, blog_article_status_id, title, content, created_at, updated_at, image_name) SELECT id, blog_article_status_id, title, content, created_at, updated_at, image_name FROM __temp__blog_article');
        $this->addSql('DROP TABLE __temp__blog_article');
        $this->addSql('CREATE INDEX IDX_EECCB3E5F8DF14FF ON blog_article (blog_article_status_id)');
        $this->addSql('DROP INDEX IDX_6C78CAA8CB76011C');
        $this->addSql('DROP INDEX IDX_6C78CAA89452A475');
        $this->addSql('CREATE TEMPORARY TABLE __temp__blog_article_blog_category AS SELECT blog_article_id, blog_category_id FROM blog_article_blog_category');
        $this->addSql('DROP TABLE blog_article_blog_category');
        $this->addSql('CREATE TABLE blog_article_blog_category (blog_article_id INTEGER NOT NULL, blog_category_id INTEGER NOT NULL, PRIMARY KEY(blog_article_id, blog_category_id), CONSTRAINT FK_6C78CAA89452A475 FOREIGN KEY (blog_article_id) REFERENCES blog_article (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_6C78CAA8CB76011C FOREIGN KEY (blog_category_id) REFERENCES blog_category (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO blog_article_blog_category (blog_article_id, blog_category_id) SELECT blog_article_id, blog_category_id FROM __temp__blog_article_blog_category');
        $this->addSql('DROP TABLE __temp__blog_article_blog_category');
        $this->addSql('CREATE INDEX IDX_6C78CAA8CB76011C ON blog_article_blog_category (blog_category_id)');
        $this->addSql('CREATE INDEX IDX_6C78CAA89452A475 ON blog_article_blog_category (blog_article_id)');
        $this->addSql('DROP INDEX IDX_670DBECFA76ED395');
        $this->addSql('DROP INDEX IDX_670DBECF9452A475');
        $this->addSql('CREATE TEMPORARY TABLE __temp__blog_article_user AS SELECT blog_article_id, user_id FROM blog_article_user');
        $this->addSql('DROP TABLE blog_article_user');
        $this->addSql('CREATE TABLE blog_article_user (blog_article_id INTEGER NOT NULL, user_id INTEGER NOT NULL, PRIMARY KEY(blog_article_id, user_id), CONSTRAINT FK_670DBECF9452A475 FOREIGN KEY (blog_article_id) REFERENCES blog_article (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_670DBECFA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO blog_article_user (blog_article_id, user_id) SELECT blog_article_id, user_id FROM __temp__blog_article_user');
        $this->addSql('DROP TABLE __temp__blog_article_user');
        $this->addSql('CREATE INDEX IDX_670DBECFA76ED395 ON blog_article_user (user_id)');
        $this->addSql('CREATE INDEX IDX_670DBECF9452A475 ON blog_article_user (blog_article_id)');
        $this->addSql('DROP INDEX IDX_CB5F6A58F675F31B');
        $this->addSql('CREATE TEMPORARY TABLE __temp__blog_article_comment AS SELECT id, author_id, content, created_at, updated_at FROM blog_article_comment');
        $this->addSql('DROP TABLE blog_article_comment');
        $this->addSql('CREATE TABLE blog_article_comment (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, author_id INTEGER NOT NULL, blog_article_id INTEGER NOT NULL, content CLOB NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, CONSTRAINT FK_CB5F6A58F675F31B FOREIGN KEY (author_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_CB5F6A589452A475 FOREIGN KEY (blog_article_id) REFERENCES blog_article (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO blog_article_comment (id, author_id, content, created_at, updated_at) SELECT id, author_id, content, created_at, updated_at FROM __temp__blog_article_comment');
        $this->addSql('DROP TABLE __temp__blog_article_comment');
        $this->addSql('CREATE INDEX IDX_CB5F6A58F675F31B ON blog_article_comment (author_id)');
        $this->addSql('CREATE INDEX IDX_CB5F6A589452A475 ON blog_article_comment (blog_article_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__blog_category AS SELECT id, title, description, created_at, udpated_at FROM blog_category');
        $this->addSql('DROP TABLE blog_category');
        $this->addSql('CREATE TABLE blog_category (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL)');
        $this->addSql('INSERT INTO blog_category (id, title, description, created_at, updated_at) SELECT id, title, description, created_at, udpated_at FROM __temp__blog_category');
        $this->addSql('DROP TABLE __temp__blog_category');
        $this->addSql('DROP INDEX IDX_AA29BCBB2D98BF9');
        $this->addSql('CREATE TEMPORARY TABLE __temp__chip AS SELECT id, constructor_id, name, producted_at FROM chip');
        $this->addSql('DROP TABLE chip');
        $this->addSql('CREATE TABLE chip (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, constructor_id INTEGER NOT NULL, name VARCHAR(255) NOT NULL, producted_at DATETIME NOT NULL, CONSTRAINT FK_AA29BCBB2D98BF9 FOREIGN KEY (constructor_id) REFERENCES constructor (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO chip (id, constructor_id, name, producted_at) SELECT id, constructor_id, name, producted_at FROM __temp__chip');
        $this->addSql('DROP TABLE __temp__chip');
        $this->addSql('CREATE INDEX IDX_AA29BCBB2D98BF9 ON chip (constructor_id)');
        $this->addSql('DROP INDEX IDX_84CE322B84BBDA7');
        $this->addSql('DROP INDEX IDX_84CE322BBBEB6CF7');
        $this->addSql('CREATE TEMPORARY TABLE __temp__coin_algorithm AS SELECT coin_id, algorithm_id FROM coin_algorithm');
        $this->addSql('DROP TABLE coin_algorithm');
        $this->addSql('CREATE TABLE coin_algorithm (coin_id INTEGER NOT NULL, algorithm_id INTEGER NOT NULL, PRIMARY KEY(coin_id, algorithm_id), CONSTRAINT FK_84CE322B84BBDA7 FOREIGN KEY (coin_id) REFERENCES coin (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_84CE322BBBEB6CF7 FOREIGN KEY (algorithm_id) REFERENCES algorithm (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO coin_algorithm (coin_id, algorithm_id) SELECT coin_id, algorithm_id FROM __temp__coin_algorithm');
        $this->addSql('DROP TABLE __temp__coin_algorithm');
        $this->addSql('CREATE INDEX IDX_84CE322B84BBDA7 ON coin_algorithm (coin_id)');
        $this->addSql('CREATE INDEX IDX_84CE322BBBEB6CF7 ON coin_algorithm (algorithm_id)');
        $this->addSql('DROP INDEX IDX_49FEA15744F5D008');
        $this->addSql('DROP INDEX IDX_49FEA157A588ADB3');
        $this->addSql('CREATE TEMPORARY TABLE __temp__component AS SELECT id, brand_id, chip_id, name, producted_at, freq_oc, freq_base, bandwidth, memory_interface, power FROM component');
        $this->addSql('DROP TABLE component');
        $this->addSql('CREATE TABLE component (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, brand_id INTEGER NOT NULL, chip_id INTEGER NOT NULL, name VARCHAR(255) NOT NULL, producted_at DATETIME NOT NULL, freq_oc INTEGER NOT NULL, freq_base INTEGER DEFAULT NULL, bandwidth INTEGER NOT NULL, memory_interface INTEGER DEFAULT NULL, power INTEGER DEFAULT NULL, CONSTRAINT FK_49FEA15744F5D008 FOREIGN KEY (brand_id) REFERENCES brand (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_49FEA157A588ADB3 FOREIGN KEY (chip_id) REFERENCES chip (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO component (id, brand_id, chip_id, name, producted_at, freq_oc, freq_base, bandwidth, memory_interface, power) SELECT id, brand_id, chip_id, name, producted_at, freq_oc, freq_base, bandwidth, memory_interface, power FROM __temp__component');
        $this->addSql('DROP TABLE __temp__component');
        $this->addSql('CREATE INDEX IDX_49FEA15744F5D008 ON component (brand_id)');
        $this->addSql('CREATE INDEX IDX_49FEA157A588ADB3 ON component (chip_id)');
        $this->addSql('DROP INDEX IDX_D3C7861A7B3406DF');
        $this->addSql('DROP INDEX IDX_D3C7861A84BBDA7');
        $this->addSql('CREATE TEMPORARY TABLE __temp__pool_coin AS SELECT pool_id, coin_id FROM pool_coin');
        $this->addSql('DROP TABLE pool_coin');
        $this->addSql('CREATE TABLE pool_coin (pool_id INTEGER NOT NULL, coin_id INTEGER NOT NULL, PRIMARY KEY(pool_id, coin_id), CONSTRAINT FK_D3C7861A7B3406DF FOREIGN KEY (pool_id) REFERENCES pool (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_D3C7861A84BBDA7 FOREIGN KEY (coin_id) REFERENCES coin (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO pool_coin (pool_id, coin_id) SELECT pool_id, coin_id FROM __temp__pool_coin');
        $this->addSql('DROP TABLE __temp__pool_coin');
        $this->addSql('CREATE INDEX IDX_D3C7861A7B3406DF ON pool_coin (pool_id)');
        $this->addSql('CREATE INDEX IDX_D3C7861A84BBDA7 ON pool_coin (coin_id)');
        $this->addSql('DROP INDEX IDX_7CE748AA76ED395');
        $this->addSql('CREATE TEMPORARY TABLE __temp__reset_password_request AS SELECT id, user_id, selector, hashed_token, requested_at, expires_at FROM reset_password_request');
        $this->addSql('DROP TABLE reset_password_request');
        $this->addSql('CREATE TABLE reset_password_request (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, selector VARCHAR(20) NOT NULL, hashed_token VARCHAR(100) NOT NULL, requested_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
        , expires_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
        , CONSTRAINT FK_7CE748AA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO reset_password_request (id, user_id, selector, hashed_token, requested_at, expires_at) SELECT id, user_id, selector, hashed_token, requested_at, expires_at FROM __temp__reset_password_request');
        $this->addSql('DROP TABLE __temp__reset_password_request');
        $this->addSql('CREATE INDEX IDX_7CE748AA76ED395 ON reset_password_request (user_id)');
        $this->addSql('DROP INDEX UNIQ_D95AB405A76ED395');
        $this->addSql('CREATE TEMPORARY TABLE __temp__user_profile AS SELECT id, user_id, biography, url, avatar_name, created_at, updated_at FROM user_profile');
        $this->addSql('DROP TABLE user_profile');
        $this->addSql('CREATE TABLE user_profile (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, biography CLOB DEFAULT NULL, url VARCHAR(255) DEFAULT NULL, avatar_name VARCHAR(255) DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, CONSTRAINT FK_D95AB405A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO user_profile (id, user_id, biography, url, avatar_name, created_at, updated_at) SELECT id, user_id, biography, url, avatar_name, created_at, updated_at FROM __temp__user_profile');
        $this->addSql('DROP TABLE __temp__user_profile');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D95AB405A76ED395 ON user_profile (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX IDX_B70C48FEA76ED395');
        $this->addSql('DROP INDEX IDX_B70C48FEBBEB6CF7');
        $this->addSql('DROP INDEX IDX_B70C48FE84BBDA7');
        $this->addSql('CREATE TEMPORARY TABLE __temp__benchmark AS SELECT id, user_id, algorithm_id, coin_id, hash, created_at FROM benchmark');
        $this->addSql('DROP TABLE benchmark');
        $this->addSql('CREATE TABLE benchmark (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER DEFAULT NULL, algorithm_id INTEGER NOT NULL, coin_id INTEGER NOT NULL, hash VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('INSERT INTO benchmark (id, user_id, algorithm_id, coin_id, hash, created_at) SELECT id, user_id, algorithm_id, coin_id, hash, created_at FROM __temp__benchmark');
        $this->addSql('DROP TABLE __temp__benchmark');
        $this->addSql('CREATE INDEX IDX_B70C48FEA76ED395 ON benchmark (user_id)');
        $this->addSql('CREATE INDEX IDX_B70C48FEBBEB6CF7 ON benchmark (algorithm_id)');
        $this->addSql('CREATE INDEX IDX_B70C48FE84BBDA7 ON benchmark (coin_id)');
        $this->addSql('DROP INDEX IDX_DDD0791EE80D127B');
        $this->addSql('DROP INDEX IDX_DDD0791EE2ABAFFF');
        $this->addSql('CREATE TEMPORARY TABLE __temp__benchmark_component AS SELECT benchmark_id, component_id FROM benchmark_component');
        $this->addSql('DROP TABLE benchmark_component');
        $this->addSql('CREATE TABLE benchmark_component (benchmark_id INTEGER NOT NULL, component_id INTEGER NOT NULL, PRIMARY KEY(benchmark_id, component_id))');
        $this->addSql('INSERT INTO benchmark_component (benchmark_id, component_id) SELECT benchmark_id, component_id FROM __temp__benchmark_component');
        $this->addSql('DROP TABLE __temp__benchmark_component');
        $this->addSql('CREATE INDEX IDX_DDD0791EE80D127B ON benchmark_component (benchmark_id)');
        $this->addSql('CREATE INDEX IDX_DDD0791EE2ABAFFF ON benchmark_component (component_id)');
        $this->addSql('DROP INDEX IDX_EECCB3E5F8DF14FF');
        $this->addSql('CREATE TEMPORARY TABLE __temp__blog_article AS SELECT id, blog_article_status_id, title, content, created_at, updated_at, image_name FROM blog_article');
        $this->addSql('DROP TABLE blog_article');
        $this->addSql('CREATE TABLE blog_article (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, blog_article_status_id INTEGER NOT NULL, title VARCHAR(255) NOT NULL, content VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, image_name VARCHAR(255) NOT NULL)');
        $this->addSql('INSERT INTO blog_article (id, blog_article_status_id, title, content, created_at, updated_at, image_name) SELECT id, blog_article_status_id, title, content, created_at, updated_at, image_name FROM __temp__blog_article');
        $this->addSql('DROP TABLE __temp__blog_article');
        $this->addSql('CREATE INDEX IDX_EECCB3E5F8DF14FF ON blog_article (blog_article_status_id)');
        $this->addSql('DROP INDEX IDX_6C78CAA89452A475');
        $this->addSql('DROP INDEX IDX_6C78CAA8CB76011C');
        $this->addSql('CREATE TEMPORARY TABLE __temp__blog_article_blog_category AS SELECT blog_article_id, blog_category_id FROM blog_article_blog_category');
        $this->addSql('DROP TABLE blog_article_blog_category');
        $this->addSql('CREATE TABLE blog_article_blog_category (blog_article_id INTEGER NOT NULL, blog_category_id INTEGER NOT NULL, PRIMARY KEY(blog_article_id, blog_category_id))');
        $this->addSql('INSERT INTO blog_article_blog_category (blog_article_id, blog_category_id) SELECT blog_article_id, blog_category_id FROM __temp__blog_article_blog_category');
        $this->addSql('DROP TABLE __temp__blog_article_blog_category');
        $this->addSql('CREATE INDEX IDX_6C78CAA89452A475 ON blog_article_blog_category (blog_article_id)');
        $this->addSql('CREATE INDEX IDX_6C78CAA8CB76011C ON blog_article_blog_category (blog_category_id)');
        $this->addSql('DROP INDEX IDX_CB5F6A58F675F31B');
        $this->addSql('DROP INDEX IDX_CB5F6A589452A475');
        $this->addSql('CREATE TEMPORARY TABLE __temp__blog_article_comment AS SELECT id, author_id, content, created_at, updated_at FROM blog_article_comment');
        $this->addSql('DROP TABLE blog_article_comment');
        $this->addSql('CREATE TABLE blog_article_comment (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, author_id INTEGER NOT NULL, content CLOB NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL)');
        $this->addSql('INSERT INTO blog_article_comment (id, author_id, content, created_at, updated_at) SELECT id, author_id, content, created_at, updated_at FROM __temp__blog_article_comment');
        $this->addSql('DROP TABLE __temp__blog_article_comment');
        $this->addSql('CREATE INDEX IDX_CB5F6A58F675F31B ON blog_article_comment (author_id)');
        $this->addSql('DROP INDEX IDX_670DBECF9452A475');
        $this->addSql('DROP INDEX IDX_670DBECFA76ED395');
        $this->addSql('CREATE TEMPORARY TABLE __temp__blog_article_user AS SELECT blog_article_id, user_id FROM blog_article_user');
        $this->addSql('DROP TABLE blog_article_user');
        $this->addSql('CREATE TABLE blog_article_user (blog_article_id INTEGER NOT NULL, user_id INTEGER NOT NULL, PRIMARY KEY(blog_article_id, user_id))');
        $this->addSql('INSERT INTO blog_article_user (blog_article_id, user_id) SELECT blog_article_id, user_id FROM __temp__blog_article_user');
        $this->addSql('DROP TABLE __temp__blog_article_user');
        $this->addSql('CREATE INDEX IDX_670DBECF9452A475 ON blog_article_user (blog_article_id)');
        $this->addSql('CREATE INDEX IDX_670DBECFA76ED395 ON blog_article_user (user_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__blog_category AS SELECT id, title, description, created_at, updated_at FROM blog_category');
        $this->addSql('DROP TABLE blog_category');
        $this->addSql('CREATE TABLE blog_category (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, udpated_at DATETIME NOT NULL)');
        $this->addSql('INSERT INTO blog_category (id, title, description, created_at, udpated_at) SELECT id, title, description, created_at, updated_at FROM __temp__blog_category');
        $this->addSql('DROP TABLE __temp__blog_category');
        $this->addSql('DROP INDEX IDX_AA29BCBB2D98BF9');
        $this->addSql('CREATE TEMPORARY TABLE __temp__chip AS SELECT id, constructor_id, name, producted_at FROM chip');
        $this->addSql('DROP TABLE chip');
        $this->addSql('CREATE TABLE chip (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, constructor_id INTEGER NOT NULL, name VARCHAR(255) NOT NULL, producted_at DATETIME NOT NULL)');
        $this->addSql('INSERT INTO chip (id, constructor_id, name, producted_at) SELECT id, constructor_id, name, producted_at FROM __temp__chip');
        $this->addSql('DROP TABLE __temp__chip');
        $this->addSql('CREATE INDEX IDX_AA29BCBB2D98BF9 ON chip (constructor_id)');
        $this->addSql('DROP INDEX IDX_84CE322B84BBDA7');
        $this->addSql('DROP INDEX IDX_84CE322BBBEB6CF7');
        $this->addSql('CREATE TEMPORARY TABLE __temp__coin_algorithm AS SELECT coin_id, algorithm_id FROM coin_algorithm');
        $this->addSql('DROP TABLE coin_algorithm');
        $this->addSql('CREATE TABLE coin_algorithm (coin_id INTEGER NOT NULL, algorithm_id INTEGER NOT NULL, PRIMARY KEY(coin_id, algorithm_id))');
        $this->addSql('INSERT INTO coin_algorithm (coin_id, algorithm_id) SELECT coin_id, algorithm_id FROM __temp__coin_algorithm');
        $this->addSql('DROP TABLE __temp__coin_algorithm');
        $this->addSql('CREATE INDEX IDX_84CE322B84BBDA7 ON coin_algorithm (coin_id)');
        $this->addSql('CREATE INDEX IDX_84CE322BBBEB6CF7 ON coin_algorithm (algorithm_id)');
        $this->addSql('DROP INDEX IDX_49FEA15744F5D008');
        $this->addSql('DROP INDEX IDX_49FEA157A588ADB3');
        $this->addSql('CREATE TEMPORARY TABLE __temp__component AS SELECT id, brand_id, chip_id, name, producted_at, freq_oc, freq_base, bandwidth, memory_interface, power FROM component');
        $this->addSql('DROP TABLE component');
        $this->addSql('CREATE TABLE component (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, brand_id INTEGER NOT NULL, chip_id INTEGER NOT NULL, name VARCHAR(255) NOT NULL, producted_at DATETIME NOT NULL, freq_oc INTEGER NOT NULL, freq_base INTEGER DEFAULT NULL, bandwidth INTEGER NOT NULL, memory_interface INTEGER DEFAULT NULL, power INTEGER DEFAULT NULL)');
        $this->addSql('INSERT INTO component (id, brand_id, chip_id, name, producted_at, freq_oc, freq_base, bandwidth, memory_interface, power) SELECT id, brand_id, chip_id, name, producted_at, freq_oc, freq_base, bandwidth, memory_interface, power FROM __temp__component');
        $this->addSql('DROP TABLE __temp__component');
        $this->addSql('CREATE INDEX IDX_49FEA15744F5D008 ON component (brand_id)');
        $this->addSql('CREATE INDEX IDX_49FEA157A588ADB3 ON component (chip_id)');
        $this->addSql('DROP INDEX IDX_D3C7861A7B3406DF');
        $this->addSql('DROP INDEX IDX_D3C7861A84BBDA7');
        $this->addSql('CREATE TEMPORARY TABLE __temp__pool_coin AS SELECT pool_id, coin_id FROM pool_coin');
        $this->addSql('DROP TABLE pool_coin');
        $this->addSql('CREATE TABLE pool_coin (pool_id INTEGER NOT NULL, coin_id INTEGER NOT NULL, PRIMARY KEY(pool_id, coin_id))');
        $this->addSql('INSERT INTO pool_coin (pool_id, coin_id) SELECT pool_id, coin_id FROM __temp__pool_coin');
        $this->addSql('DROP TABLE __temp__pool_coin');
        $this->addSql('CREATE INDEX IDX_D3C7861A7B3406DF ON pool_coin (pool_id)');
        $this->addSql('CREATE INDEX IDX_D3C7861A84BBDA7 ON pool_coin (coin_id)');
        $this->addSql('DROP INDEX IDX_7CE748AA76ED395');
        $this->addSql('CREATE TEMPORARY TABLE __temp__reset_password_request AS SELECT id, user_id, selector, hashed_token, requested_at, expires_at FROM reset_password_request');
        $this->addSql('DROP TABLE reset_password_request');
        $this->addSql('CREATE TABLE reset_password_request (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, selector VARCHAR(20) NOT NULL, hashed_token VARCHAR(100) NOT NULL, requested_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
        , expires_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
        )');
        $this->addSql('INSERT INTO reset_password_request (id, user_id, selector, hashed_token, requested_at, expires_at) SELECT id, user_id, selector, hashed_token, requested_at, expires_at FROM __temp__reset_password_request');
        $this->addSql('DROP TABLE __temp__reset_password_request');
        $this->addSql('CREATE INDEX IDX_7CE748AA76ED395 ON reset_password_request (user_id)');
        $this->addSql('DROP INDEX UNIQ_D95AB405A76ED395');
        $this->addSql('CREATE TEMPORARY TABLE __temp__user_profile AS SELECT id, user_id, biography, url, avatar_name, created_at, updated_at FROM user_profile');
        $this->addSql('DROP TABLE user_profile');
        $this->addSql('CREATE TABLE user_profile (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, user_id INTEGER NOT NULL, biography CLOB DEFAULT NULL, url VARCHAR(255) DEFAULT NULL, avatar_name VARCHAR(255) DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL)');
        $this->addSql('INSERT INTO user_profile (id, user_id, biography, url, avatar_name, created_at, updated_at) SELECT id, user_id, biography, url, avatar_name, created_at, updated_at FROM __temp__user_profile');
        $this->addSql('DROP TABLE __temp__user_profile');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D95AB405A76ED395 ON user_profile (user_id)');
    }
}
