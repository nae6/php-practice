# php-practice

PHPで学習した内容の記録です

## 使用技術

- PHP 8.4
- nginx 1.31.3

## 作成したプログラム

### 商品価格計算プログラム

COACHTECH 教材 Tutorial 7-1「PHPの基礎 ハンズオン演習」で作成した成果物です。
PHPの変数、データ型、演算子、文字列操作を使った商品価格計算プログラムを作成しました。

### 成績判定システム

COACHTECH 教材 Tutorial 7-2「制御構文 ハンズオン演習」で作成した成果物です。
関数、条件分岐、foreachを使った成績判定システムを作成しました。

### ユーザー管理プログラム

COACHTECH 教材 Tutorial 7-3「オブジェクト指向 ハンズオン演習」で作成した成果物です。
ユーザー情報を管理するシンプルなプログラムで、ユーザー情報を表示する機能を実装しています。

### ユーザー登録システム

COACHTECH 教材 Tutorial 7-4「フォームとデータ受け渡し ハンズオン演習」で作成した成果物です。
ユーザーの名前・メールアドレス・年齢を登録するフォームを作成しました。

## 学んだこと

### 1 商品価格計算プログラム

- 変数の使い方
- 変数を用いた演算式の書き方
- 変数を文字列に埋め込んだ表示の仕方

### 2 成績判定システム

- if・elseif・else を使った条件分岐
- foreach で配列の各要素を順に処理する書き方
- 関数の定義と呼び出し、count() などの配列関数

### 3 ユーザー管理プログラム

- クラスを定義してオブジェクトを生成する基本の書き方
- プロパティとメソッドの定義、$thisを用いたアクセス方法
- コンストラクタでを用いたオブジェクト初期化の方法

### 4 ユーザー登録システム

- HTMLフォームから PHP に値を渡す仕組み（$_POST、$_GET）
- 入力 → 確認 → 完了 の3画面遷移と、画面間のデータ受け渡し
- htmlspecialchars によるXSS対策の必要性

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

### 3. 各アドレスにアクセスする

[商品価格計算プログラム](http://localhost:8000/php-basics-practice/price_calculator.php)

[成績判定システム](http://localhost:8000/php-control-practice/grade_calculator.php)

[ユーザー管理プログラム](http://localhost:8000/php-oop-practice/user.php)

[ユーザー登録システム](http://localhost:8000/php-form-practice/input.php)
