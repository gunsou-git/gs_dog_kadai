<?php
require_once('funcs.php');

// 1. DB接続
$pdo = db_conn();

// 2. SQL作成（飼い主と犬を、gs_pet_table の owner_id でつなげて取り出す）
// カラム名が同じ id と date は、AS で別の名前を付けて区別する
$stmt = $pdo->prepare('SELECT
                            gs_owner_table.id AS owner_id,
                            gs_owner_table.owner_name,
                            gs_owner_table.email,
                            gs_owner_table.phone,
                            gs_owner_table.date AS owner_date,
                            gs_pet_table.id AS dog_id,
                            gs_pet_table.dog_name,
                            gs_pet_table.breed,
                            gs_pet_table.sex,
                            gs_pet_table.birthday,
                            gs_pet_table.memo
                        FROM gs_owner_table
                        LEFT JOIN gs_pet_table ON gs_owner_table.id = gs_pet_table.owner_id
                        ORDER BY gs_owner_table.id DESC, gs_pet_table.id ASC');

// 3. 実行
try {
    $stmt->execute();
} catch (PDOException $e) {
    db_error('SQLError', $e);
}

// 4. 実行後の処理
// 結果は「犬1頭につき1行」なので、同じ飼い主の行を1つにまとめる
$owners = [];
$dog_count = 0;
while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $id = $result['owner_id'];
    if (!isset($owners[$id])) {
        $owners[$id] = $result;
        $owners[$id]['dogs'] = [];
    }
    // 犬がいない飼い主の場合、dog_id は NULL になる
    if ($result['dog_id'] !== null) {
        $owners[$id]['dogs'][] = $result;
        $dog_count++;
    }
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>登録情報の一覧</title>
    <link rel="stylesheet" href="css/style.css?v=2">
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
        <h2>登録情報（飼い主<?= count($owners) ?>人・犬<?= $dog_count ?>頭）</h2>

        <?php if (count($owners) === 0): ?>
            <p>まだ登録がありません。<a href="index.php">最初の1件を登録する</a></p>
        <?php endif; ?>

        <?php foreach ($owners as $id => $owner): ?>
            <article id="owner-<?= h($id) ?>">
                <h3><?= h($owner['owner_name']) ?>さん</h3>
                <dl>
                    <dt>メール</dt>
                    <dd><?= h($owner['email']) ?></dd>
                    <dt>電話番号</dt>
                    <dd><?= $owner['phone'] === '' ? '未登録' : h($owner['phone']) ?></dd>
                </dl>

                <h4>愛犬（<?= count($owner['dogs']) ?>頭）</h4>
                <ul class="dog-list">
                    <?php foreach ($owner['dogs'] as $dog): ?>
                        <li>
                            <strong><?= h($dog['dog_name']) ?></strong>
                            <span><?= h($dog['breed']) ?>・<?= h($dog['sex']) ?></span>
                            <span>誕生日：<?= $dog['birthday'] === null ? '未登録' : h($dog['birthday']) ?></span>
                            <?php if ($dog['memo'] !== ''): ?>
                                <p><?= nl2br(h($dog['memo'])) ?></p>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p><a href="dog_add.php?owner_id=<?= h($id) ?>">＋ この飼い主に犬を追加</a></p>
                <p class="date">登録日時：<?= h($owner['owner_date']) ?></p>
            </article>
        <?php endforeach; ?>
    </main>
</body>

</html>
