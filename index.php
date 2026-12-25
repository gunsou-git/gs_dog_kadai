<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>飼い主登録</title>
    <link rel="stylesheet" href="css/style.css">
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
        <!-- 入力した内容を insert.php に POST で送る -->
        <form method="POST" action="insert.php">
            <h3>飼い主さん</h3>

            <label for="owner_name">お名前</label>
            <input type="text" id="owner_name" name="owner_name" maxlength="64" required>

            <label for="email">メールアドレス</label>
            <input type="email" id="email" name="email" maxlength="128" required>

            <label for="phone">電話番号（任意）</label>
            <input type="tel" id="phone" name="phone" maxlength="20">

            <h3>愛犬</h3>

            <label for="dog_name">犬の名前</label>
            <input type="text" id="dog_name" name="dog_name" maxlength="64" required>

            <label for="breed">犬種</label>
            <input type="text" id="breed" name="breed" maxlength="64" placeholder="例：柴犬、ミックス" required>

            <label for="sex">性別</label>
            <select id="sex" name="sex" required>
                <option value="">選択してください</option>
                <option value="オス">オス</option>
                <option value="メス">メス</option>
            </select>

            <label for="birthday">誕生日（任意）</label>
            <input type="date" id="birthday" name="birthday" max="<?= date('Y-m-d') ?>">

            <label for="memo">メモ（任意）</label>
            <textarea id="memo" name="memo" rows="4" placeholder="性格、好きなことなど"></textarea>

            <button type="submit">登録する</button>
        </form>
    </main>
</body>

</html>
