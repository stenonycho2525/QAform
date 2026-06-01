# COACHTECH お問い合わせフォーム

ユーザがお問い合わせを送信できるフォームです。

## 作成者

小谷　知代

## 使用技術

- PHP 8.3.6 
- Laravel 10.50.2
- MySQL 8.0
- Docker / Laravel Sail

## ER図

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email
        string tel
        text content
        timestamp created_at
        timestamp updated_at
    }
```

## 開発環境URL

http://localhost/

## 動作環境

PHP 8.3.6
Laravel Framework 10.50.2
Docker version 29.3.1
MySQL 8.4.9

## 環境構築手順

1. **Laravelプロジェクトを作成**

    docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
    laravelsail/php82-composer:latest \
    composer create-project laravel/laravel:^10.0 project

2. **Laravel Sailのインストール**

    docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
    laravelsail/php82-composer:latest \
    composer require laravel/sail --dev

3. **Sailの設定ファイルを生成**

    docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
    laravelsail/php82-composer:latest \
    php artisan sail:install --with=mysql

4. **phpMyAdminを追加**

    compose.yamlに下記を追加。

    phpmyadmin:
        image: 'phpmyadmin:latest'
        ports:
            - '${FORWARD_PHPMYADMIN_PORT:-8080}:80'
        environment:
            PMA_HOST: mysql
            PMA_USER: '${DB_USERNAME}'
            PMA_PASSWORD: '${DB_PASSWORD}'
        networks:
            - sail
        depends_on:
            - mysql

5. **Sailの起動とエイリアス設定**

    ./vendor/bin/sail up -d
    echo "alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'" >> ~/.bashrc
    exec $SHELL

6. **アプリケーションキーを生成**

    ./vendor/bin/sail artisan key:generate

7. **アプリケーションへのアクセス**

    http://localhostへアクセス。

## 機能一覧

- ユーザ登録ができます。
- ユーザ登録後、名前、メールアドレス、電話番号を入力し、お問い合わせ内容を記入してユーザが問い合わせを送信することができます。
- ログイン、ログアウトができます。
