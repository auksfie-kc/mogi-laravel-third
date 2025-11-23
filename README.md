# 飲食店予約アプリ　（Restaurant Reserve App）

ユーザーが飲食店を検索・予約でき、
店舗オーナーが予約管理・店舗情報を編集できる Web アプリケーションです。
![トップ画面](./top.png)

---

##  作成した目的
本アプリケーションは、
自社グループの飲食店向けに独自の予約システムを構築することを目的として開発しました。
外部予約サービスを利用すると、
掲載料・予約件数ごとに手数料などが発生し店舗の負担となります。
そのため、
外部サービスに依存せず、自社内で完結する予約システムを持つことで、コスト削減と予約管理の効率化を実現することを目的として本アプリを制作しました。


##  機能一覧
### ユーザー側(User)

- ユーザー登録・ログイン機能（Fortify認証）
- 店舗一覧閲覧
- 検索機能（エリア・ジャンル・キーワード）
- 店舗詳細閲覧
- 予約機能
  - 日付・時間・人数を指定して予約
  - 予約内容の変更
  - キャンセル（削除）
- お気に入り登録 / 解除
- QRコード表示（来店時のチェック用）
- Stripe 決済機能（来店後の決済）
- 来店済み一覧表示
- レビュー投稿（★評価＋コメント）
- レビュー閲覧
- リマインドメール（予約当日の朝に自動送信）


### 管理者側(Admin)

- 管理者登録・ログイン機能 (認証)
- 店舗代表者アカウント登録
- 店舗代表者一覧
- ユーザーへお知らせメール送信


### 店舗側(Owner)

- オーナーログイン機能 (認証)
- 店舗情報編集
  - 店名 / 地域 / ジャンル
  - 説明文
  - 住所 / 電話番号
  - 店舗画像の変更
- 予約一覧管理
  - 予約詳細確認
  - 来店確認（QRコード照合）
  - 予約ステータス変更（reserved / arrived / canceled ）

### その他 共通機能
- レスポンシブデザイン（768px以下最適化）：User側
- バリデーション（FormRequest）
- seed/factory によるダミーデータ自動生成

---

##  環境構築

### Dockerビルド

1.クローンする
git clone https://github.com/auksfie-kc/mogi-laravel-third.git

2.ファイルに入る
cd mogi-laravel-third

3.Docker Desktopアプリを立ち上げる

4.Dockerをビルドする
docker-compose up -d --build

### Laravel環境構築

1. Laravelのコンテナに入る
docker-compose exec php bash

2. パッケージのインストール
composer install

3. .env.exampleファイルをコピーして.envを作成
cp .env.example .env

4. .envに以下の環境変数を追加(Docker設定と同じ値にしてください)

DB_CONNECTION=mysql

DB_HOST=mysql

DB_PORT=3306

DB_DATABASE=restaurant_db

DB_USERNAME=laravel_user

DB_PASSWORD=laravel_pass


5. アプリケーションキーの作成
php artisan key:generate

6. マイグレーションの実行
php artisan migrate

7. シーディングの実行
php artisan db:seed


### アプリの起動確認

1. コンテナを起動後、ブラウザで以下にアクセスしてください
http://localhost/

2. 自動的に店舗一覧のトップ画面（/）にリダイレクトされます。

3. 登録後、ログイン画面からログイン可能です。

---
##  テーブル仕様

### users テーブル

| カラム名     | 型              | PRIMARY KEY | UNIQUE KEY | NOT NULL | FOREIGN KEY |
|--------------|------------------|--------------|-------------|-----------|--------------|
| id           | unsigned bigint  | ◯            |             | ◯         |              |
| name         | string           |              |             | ◯         |              |
| email        | string           |              | ◯           | ◯         |              |
| password     | string           |              |             | ◯         |              |
| created_at   | timestamp        |              |             |           |              |
| updated_at   | timestamp        |              |             |           |              |

### shops テーブル

| カラム名     | 型              | PRIMARY KEY | UNIQUE KEY | NOT NULL | FOREIGN KEY  |
|--------------|------------------|--------------|-------------|-----------|---------------|
| id           | unsigned bigint  | ◯            |             | ◯         |               |
| owner_id     | unsigned bigint  |              |             | ◯         | owners(id)    |
| name         | string           |              |             | ◯         |               |
| area         | string           |              |             |           |               |
| genre        | string           |              |             |           |               |
| description  | text             |              |             |           |               |
| address      | string           |              |             |           |               |
| phone        | string           |              |             |           |               |
| image        | string           |              |             |           |               |
| created_at   | timestamp        |              |             |           |               |
| updated_at   | timestamp        |              |             |           |               |

### reservations テーブル

| カラム名         | 型              | PRIMARY KEY | UNIQUE KEY | NOT NULL | FOREIGN KEY   |
|------------------|------------------|--------------|-------------|-----------|----------------|
| id               | unsigned bigint  | ◯            |             | ◯         |                |
| user_id          | unsigned bigint  |              |             | ◯         | users(id)      |
| shop_id          | unsigned bigint  |              |             | ◯         | shops(id)      |
| reservation_date | date             |              |             | ◯         |                |
| reservation_time | time             |              |             | ◯         |                |
| people           | integer          |              |             | ◯         |                |
| status           | enum             |              |             | ◯         |                |
| created_at       | timestamp        |              |             |           |                |
| updated_at       | timestamp        |              |             |           |                |

### favorites テーブル

| カラム名     | 型              | PRIMARY KEY | UNIQUE KEY | NOT NULL | FOREIGN KEY  |
|--------------|------------------|--------------|-------------|-----------|---------------|
| id           | unsigned bigint  | ◯            |             | ◯         |               |
| user_id      | unsigned bigint  |              |             | ◯         | users(id)     |
| shop_id      | unsigned bigint  |              |             | ◯         | shops(id)     |
| created_at   | timestamp        |              |             |           |               |
| updated_at   | timestamp        |              |             |           |               |

### reviews テーブル

| カラム名       | 型              | PRIMARY KEY | UNIQUE KEY | NOT NULL | FOREIGN KEY      |
|----------------|------------------|--------------|-------------|-----------|-------------------|
| id             | unsigned bigint  | ◯            |             | ◯         |                   |
| reservation_id | unsigned bigint  |              |             | ◯         | reservations(id)  |
| user_id        | unsigned bigint  |              |             | ◯         | users(id)         |
| shop_id        | unsigned bigint  |              |             | ◯         | shops(id)         |
| rating         | tinyinteger      |              |             | ◯         |                   |
| comment        | text             |              |             |           |                   |
| created_at     | timestamp        |              |             |           |                   |
| updated_at     | timestamp        |              |             |           |                   |

### admins テーブル

| カラム名     | 型              | PRIMARY KEY | UNIQUE KEY | NOT NULL | FOREIGN KEY |
|--------------|------------------|--------------|-------------|-----------|--------------|
| id           | unsigned bigint  | ◯            |             | ◯         |              |
| name         | string           |              |             | ◯         |              |
| email        | string           |              | ◯           | ◯         |              |
| password     | string           |              |             | ◯         |              |
| created_at   | timestamp        |              |             |           |              |
| updated_at   | timestamp        |              |             |           |              |

### owners テーブル

| カラム名     | 型              | PRIMARY KEY | UNIQUE KEY | NOT NULL | FOREIGN KEY |
|--------------|------------------|--------------|-------------|-----------|--------------|
| id           | unsigned bigint  | ◯            |             | ◯         |              |
| name         | string           |              |             | ◯         |              |
| email        | string           |              | ◯           | ◯         |              |
| password     | string           |              |             | ◯         |              |
| created_at   | timestamp        |              |             |           |              |
| updated_at   | timestamp        |              |             |           |              |

##  ER図
![ER図](./mogi3.png)

この ER 図は、ユーザー（users）が店舗（shops）に対して予約（reservations）を行い、
お気に入り（favorites）やレビュー（reviews）など複数の機能と関連している構造を示しています。
また、店舗はオーナー（owners）が管理し、管理者（admins）がオーナーを管理する関係になっています。

---

##  使用技術

| 種類 | 使用技術 |
|------|-----------|
| フロントエンド | HTML / CSS / JavaScript |
| バックエンド | PHP(Laravel 8.x) |
| データベース | MySQL |
| 認証 | Laravel fortify |
| デプロイ | GitHub(コード管理) |
| メール送信 | Laravel Mail / Scheduler（リマインドメール） |
| 決済 | Stripe API（Checkout） |
| QRコード生成 | Simple QrCode（Laravel パッケージ） |

### メール送信(開発環境)
本アプリのメール送信テストは Mailtrap を使用しています。
ユーザー登録時のメール認証や、予約日のリマインドメール送信のテストが可能です。

※ Mailtrap の容量制限があるため、大量メール送信の動作確認時のみ
Ethereal Email を併用し、SMTP 通信のテストを行いました。

#### Mailtrap 用 .env 設定例

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=（Mailtrapのユーザー名）
MAIL_PASSWORD=（Mailtrapのパスワード）
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="ShopReserve運営"
```

### Stripe 決済（開発環境）

本アプリでは Stripe Checkout を利用し、店舗予約時の支払いに対応しています。
.env.example では Stripe のキーはダミー値として記載してあるため、
Stripe を動作させる場合はご自身の API キーをご設定ください。

例：
```env
STRIPE_KEY=your_stripe_publishable_key
STRIPE_SECRET=your_stripe_secret_key
```
---

## 関連リポジトリ
本アプリは単体の Laravel プロジェクトとして構築しており、関連するリポジトリはありません。


---

## URL

開発環境：http://localhost/
phpMyAdmin:http://localhost:8080/

※ 現在はローカル環境のみで動作しています。
デプロイ予定の場合は URL を追記します。

## ログイン時の注意事項

### ユーザー（会員）
- メール認証が必要です
- Mailtrap を使用するため、メールテスト環境の設定が必要です

例）
Email: test_user@example.com
Pass: password

### 店舗オーナー
Email: owner@example.com
Pass: owner

### 管理者
Email: admin@example.com
Pass: admin

※ すべて `php artisan migrate --seed` の実行で自動作成されます。