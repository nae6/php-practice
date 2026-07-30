# php-basics-practice

## 概要

COACHTECH 教材 Tutorial 7-2「制御構文 ハンズオン演習」で作成した成果物です。
関数、条件分岐、foreachを使った成績判定システムを作成しました。

## 使用技術

- PHP 8.4
- nginx 1.31.3

## 学んだこと

- if・elseif・else を使った条件分岐
- foreach で配列の各要素を順に処理する書き方
- 関数の定義と呼び出し、count() などの配列関数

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

[成績判定システム](http://localhost:8000/7-2-6_hands-on/grade_calculator.php)