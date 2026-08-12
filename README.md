## 概要

COACHTECH 教材 Tutorial 9-4「Eloquent ORM ハンズオン演習」で作成した成果物です。
Eloquent ORM を用いて、ブログシステムの投稿機能（一覧表示・新規作成・編集・削除）を行う CRUD 操作を実装しました。

## 使用技術

- PHP 8.x
- Laravel 10.x
- Eloquent ORM
- MySQL 8.0
- Laravel Sail (Docker Compose)

## 学んだこと

- Eloquent モデルを用いた CRUD 操作（`Model::all()`, `create()`, `update()`, `delete()`）の実装
- `$fillable` によるマスアサインメント対策と安全なデータ操作
- リソースコントローラー（`index`, `create`, `store`, `edit`, `update`, `delete`）でのルーティングとデータ連携
- 日時データ（`published_at`）に対する Carbon インスタンスの扱いと型キャスト設定

## 動作確認

### 1. リポジトリのクローン

```bash
git clone [https://github.com/kyomiya0220/eloquent-app-practice.git](https://github.com/kyomiya0220/eloquent-app-practice.git)
cd eloquent-app-practice
```

2. 環境構築と起動

```Bash
# 環境設定ファイルの作成
cp .env.example .env

# Sailの起動
./vendor/bin/sail up -d

# アプリケーションキーの生成
./vendor/bin/sail artisan key:generate

# データベースマイグレーションの実行
./vendor/bin/sail artisan migrate
```

3. ブラウザでのアクセス確認

ブラウザで http://localhost/posts にアクセスし、投稿一覧画面が表示されることを確認します。

新規作成: /posts/create から投稿を作成できること

編集: /posts/{id}/edit から投稿内容を更新できること

削除: 一覧画面の削除ボタンから対象の投稿が削除されること
