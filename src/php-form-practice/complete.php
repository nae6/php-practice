<?php
$name = $_POST["name"];
$email = $_POST["email"];
$age = $_POST["age"];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー登録 - 完了 </title>
</head>

<body>
    <h1>ユーザー登録（3/3）確認</h1>
    <p>
        <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>さん、登録が完了しました！<br>
        確認メールをに<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>送信しました。
    </p>
    <a href="input.php">最初に戻る</a>
</body>

</html>