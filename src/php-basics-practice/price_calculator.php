<?php
// 商品情報の定義
$product_name = "ノートパソコン";
$price = 80000;
$quantity = 2;
$tax_rate = 0.1;

// 計算処理
$subtotal = $price * $quantity;
$tax_amount = $subtotal * $tax_rate;
$total = $subtotal + $tax_amount;
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>商品価格計算プログラム</title>
</head>

<body>
    <div class="content">
        <h1>商品価格の計算</h1>

        <?php
        // 結果の表示
        echo "<p>商品名: " . $product_name . "</p>";
        echo "<p>単価: " . $price . "円</@>";
        echo "<p>数量: " . $quantity . "個</p>";
        echo "<p>小計: {$subtotal}円</p>";
        echo "<p>消費税(10%): {$tax_amount}円</p>";
        echo "<p>合計金額: {$total}円</p>";
        ?>
    </div>
</body>

</html>