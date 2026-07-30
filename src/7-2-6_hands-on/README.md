# php-basics-practice

## 概要

COACHTECH 教材 Tutorial 7-2「PHPの基礎 ハンズオン演習」で作成した成果物です。
PHPの変数、データ型、演算子、文字列操作を使った商品価格計算プログラムを作成しました。

## 使用技術

- PHP 8.4
- nginx 1.31.3

## 学んだこと

- 変数の使い方
- 変数を用いた演算式の書き方
- 変数を文字列に埋め込んだ表示の仕方

## 動作確認

### 1. リポジトリをクローン

```bash
git clone https://github.com/nae6/php-basics-practice.git
cd php-practice
```

### 2. Dockerビルド

```bash
docker compose up -d --build
```

### 3. 以下にアクセス

[商品価格計算プログラム](http://localhost:8000/7-1-6_hands-on/price_calculator.php)