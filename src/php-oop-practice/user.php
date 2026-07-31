<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>ユーザー管理システム</title>
</head>


<body>
    <h1>ユーザー管理システム</h1>

    <?php
    // クラスの定義
    class User
    {
        public string $name;
        public int $age;

        public function __construct(string $name, int $age)
        {
            $this->name = $name;
            $this->age = $age;
        }

        public function introduce()
        {
            echo "こんにちは、私は{$this->name}です。{$this->age}歳です。<br>";
        }

        public function isAdult(): bool
        {
            return $this->age >= 18;
        }

        public function getStatus(): string
        {
            return $this->isAdult() ? '成人' : '未成年';
        }
    }

    // データ
    $user1 = new User("田中太郎", 25);
    $user2 = new User("佐藤花子", 17);
    $user3 = new User("鈴木一郎", 30);

    ?>
    <div class="contents">
        <?php
        echo "<h2>自己紹介</h2>";
        $user1->introduce();
        $user2->introduce();
        $user3->introduce();

        echo "<h2>成人判定</h2>";
        echo "<p>{$user1->name}さんは{$user1->getStatus()}です。</p>";
        echo "<p>{$user2->name}さんは{$user3->getStatus()}です。</p>";
        echo "<p>{$user3->name}さんは{$user3->getStatus()}です。</p>";
        ?>
    </div>
</body>

</html>