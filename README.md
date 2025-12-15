# Pigly (体重管理アプリ)

## 🚀 環境構築
以下のコマンドを順番に実行してください。

```bash
# 1. リポジトリをクローン
git clone https://github.com/kurichan0824/weight-management.git
cd weight-management

# 2. Docker環境の構築と起動
docker-compose up -d --build

# 3. 依存パッケージのインストール
docker-compose exec php composer install

# 4. 環境設定ファイルの作成
docker-compose exec php cp .env.example .env
docker-compose exec php php artisan key:generate

# 5. データベース設定の確認（.envファイルを編集）
# 以下の内容が .env ファイルに設定されていることを確認してください：
# DB_CONNECTION=mysql
# DB_HOST=mysql
# DB_PORT=3306
# DB_DATABASE=laravel_db
# DB_USERNAME=laravel_user
# DB_PASSWORD=laravel_pass

# 設定が正しいか確認するには：
docker-compose exec php cat .env | grep DB_

# 6. データベースの準備
docker-compose exec php php artisan migrate:fresh --force
docker-compose exec php php artisan db:seed --force
```
## 使用技術(実行環境)
- PHP: 8.1.33
- Laravel: 8.83.29
- データベース: MySQL 8.0.26
- 開発環境: Docker + Docker Compose

## ER図
![Pigly ER図](./erd.png)

## テストユーザー情報
シーディングにより以下のユーザーが作成されます：
- **メールアドレス**: test@example.com
- **パスワード**: password123

## URL
- 開発環境: http://localhost/
- phpMyAdmin: http://localhost:8080/