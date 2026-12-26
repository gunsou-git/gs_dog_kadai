<?php
require_once('funcs.php');

// dog_insert.php で入力エラーがあったときは、$owner が取得済みの状態で表示される
if (!isset($owner)) {
    $owner = find_owner(db_conn(), get_text($_GET, 'owner_id'));
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>犬の追加</title>
    <link rel="stylesheet" href="css/style.css?v=2">
</head>

<body>
    <header>
        <h1>わんこ飼い主名簿</h1>
        <nav>
            <a href="index.php">登録</a>
            <a href="select.php">一覧</a>
        </nav>
    </header>

    <main>
        <h2><?= h($owner['owner_name']) ?>さんの犬を追加する</h2>
        <?php include('errors.php'); ?>

        <form method="POST" action="dog_insert.php">
            <!-- どの飼い主の犬かを、画面には出さずに送る -->
            <input type="hidden" name="owner_id" value="<?= h($owner['id']) ?>">

            <?php include('dog_fields.php'); ?>

            <button type="submit">追加する</button>
        </form>
        <p><a href="select.php#owner-<?= h($owner['id']) ?>">追加せずに一覧へ戻る</a></p>
    </main>
</body>

</html>
