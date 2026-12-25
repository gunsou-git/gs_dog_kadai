<?php
require_once('funcs.php');

// 1. DB接続
$pdo = db_conn();

// 2. SQL作成（新しく登録した順）
$stmt = $pdo->prepare('SELECT * FROM gs_dog_table ORDER BY id DESC');

// 3. 実行
try {
    $stmt->execute();
} catch (PDOException $e) {
    exit('SQLError:' . $e->getMessage());
}

// 4. 実行後の処理（1件ずつ取り出して、表示用のHTMLを $view に貯める）
$view = '';
$count = 0;
while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $count++;

    // 任意の項目が空のときは「未登録」と表示する
    $phone = $result['phone'] === '' ? '未登録' : $result['phone'];
    $birthday = $result['birthday'] === null ? '未登録' : $result['birthday'];
    $memo = $result['memo'] === '' ? 'なし' : $result['memo'];

    $view .= '<article>';
    $view .= '<h3>' . h($result['dog_name']) . '</h3>';
    $view .= '<p>' . h($result['breed']) . '・' . h($result['sex']) . '</p>';
    $view .= '<dl>';
    $view .= '<dt>誕生日</dt><dd>' . h($birthday) . '</dd>';
    $view .= '<dt>飼い主</dt><dd>' . h($result['owner_name']) . '</dd>';
    $view .= '<dt>メール</dt><dd>' . h($result['email']) . '</dd>';
    $view .= '<dt>電話番号</dt><dd>' . h($phone) . '</dd>';
    // nl2br：メモの改行を <br> に変える（h() のあとに使う）
    $view .= '<dt>メモ</dt><dd>' . nl2br(h($memo)) . '</dd>';
    $view .= '</dl>';
    $view .= '<p class="date">登録日時：' . h($result['date']) . '</p>';
    $view .= '</article>';
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- 個人情報を含むので、検索結果に出ないようにする -->
    <meta name="robots" content="noindex">
    <title>登録情報の一覧</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <h1>わんこ飼い主名簿</h1>
        <nav>
            <a href="index.php">登録</a>
            <a href="select.php" class="current">一覧</a>
        </nav>
    </header>

    <main>
        <h2>登録情報（<?= $count ?>件）</h2>
        <?php if ($count === 0): ?>
            <p>まだ登録がありません。<a href="index.php">最初の1件を登録する</a></p>
        <?php else: ?>
            <?= $view ?>
        <?php endif; ?>
    </main>
</body>

</html>
