<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>演算子を使ったプログラム</title>
</head>


<body>
    <h1>演算子を使った計算</h1>
    <div class="contents">
        <h2>割引の計算</h2>

        <?php
        // 情報の定義
        $original_price = 5000;
        $discount_rate = 0.20;

        // 計算処理
        $discount_amount = $original_price * $discount_rate;
        $final_price = $original_price - $discount_amount;

        // 結果の表示
        echo "<p>値引き前の価格: {$original_price}円</p>";
        echo "<p>割引率: {$discount_rate}%</p>";
        echo "<p>値引き後の価格: {$final_price}円</p>";
        ?>
    </div>

    <div class="contents">
        <h2>複数条件の判定</h2>

        <?php
        $age = 25;
        $is_member = true;
        $is_student = false;

        // 年齢が18歳以上かつ会員
        if ($age >= 18 && $is_member) {
            echo "<p>割引が適用されます</p>";
        }

        // 年齢が65歳以上または学生
        if ($age >= 65 || $is_student) {
            echo "<p>シニア・学生割引が適用されます</p>";
        }
        ?>
    </div>

    <div class="contents">
        <h2>偶数・奇数判定プログラム</h2>

        <?php
        $number = 7;

        if ($number % 2 === 0) {
            echo "<p>{$number}は偶数です</p>";
        } else {
            echo "<p>{$number}は奇数です</p>";
        }
        ?>
    </div>

    <div class="contents">
        <h2>複合代入演算子の練習</h2>

        <?php
        $score = 100;
        echo "初期スコア: {$score}点<br>";

        // ボーナスステージクリア
        $score += 50;
        echo "ボーナス後: {$score}点<br>";

        // ダメージを受ける
        $score -= 30;
        echo "ダメージ後: {$score}点<br>";

        // 2倍アイテム使用
        $score *= 2;
        echo "最終スコア: {$score}点<br>";
        ?>
    </div>
</body>

</html>