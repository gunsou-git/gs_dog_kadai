<?php
require_once('funcs.php');
// insert.php で入力エラーがあったときは、$errors・$owner・$dogs に値が入った状態で表示される
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>飼い主登録</title>
    <link rel="stylesheet" href="css/style.css?v=2">
</head>

<body>
    <header>
        <h1>わんこ飼い主名簿</h1>
        <nav>
            <a href="index.php" class="current">登録</a>
            <a href="select.php">一覧</a>
        </nav>
    </header>

    <main>
        <h2>飼い主と愛犬を登録する</h2>
        <?php include('errors.php'); ?>

        <form method="POST" action="insert.php">
            <fieldset>
                <legend>飼い主さん</legend>

                <label>お名前
                    <input type="text" name="owner_name" maxlength="64" value="<?= h($owner['owner_name'] ?? '') ?>" required>
                </label>

                <label>メールアドレス
                    <input type="email" name="email" maxlength="128" value="<?= h($owner['email'] ?? '') ?>" required>
                </label>

                <label>電話番号（任意）
                    <input type="tel" name="phone" maxlength="20" value="<?= h($owner['phone'] ?? '') ?>">
                </label>
            </fieldset>

            <?php include('dog_fields.php'); ?>

            <button type="submit">登録する</button>
        </form>
    </main>
</body>

</html>
