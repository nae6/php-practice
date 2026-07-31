<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>成績判定システム</title>
</head>


<body>
    <h1>成績判定システム</h1>
    <div class="contents">
        <h2>【個別成績】</h2>

        <?php
        // 情報の定義
        $students = [
            ["name" => "田中太郎", "score" => 85],
            ["name" => "佐藤花子", "score" => 92],
            ["name" => "鈴木一郎", "score" => 78],
            ["name" => "高橋美咲", "score" => 65],
            ["name" => "伊藤健太", "score" => 58],
        ];

        // 関数で評価判定
        function getGrade($score) {
            if ($score >= 90) {
                return "A";
            } elseif ($score >= 80) {
                return "B";
            } elseif ($score >= 70) {
                return "C";
            } elseif ($score >= 60) {
                return "D";
            } else {
                return "F";
            }
        }

        foreach($students as $student) {
            $name = $student["name"];
            $score = $student["score"];
            $grade = getGrade($score);

            echo "<p>{$name}: {$score}点 - 評価{$grade}</p>";
        }

        ?>
    </div>

    <div class="contents">
        <h2>【統計情報】</h2>

        <?php
        // 統計処理
        $pass_count = count(array_filter($students, function ($students) {
            return $students['score'] >= 60;
        }));

        $fail_count = count(array_filter($students, function ($students) {
            return $students['score'] < 60;
        }));

        $total_score = 0;

        foreach ($students as $student) {
            $total_score += $student['score'];
        }

        $average = $total_score / count($students);

        echo "<p>合格者数: {$pass_count}人</p>";
        echo "<p>不合格者数: {$fail_count}人</p>";
        echo "<p>平均点: {$average}点</p>";
        ?>
    </div>
</body>

</html>