<?php
require_once('funcs.php');

// POSTデータ取得（trim：前後の空白を取り除く）
$owner_name = trim($_POST['owner_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$dog_name = trim($_POST['dog_name'] ?? '');
$breed = trim($_POST['breed'] ?? '');
$sex = $_POST['sex'] ?? '';
$birthday = $_POST['birthday'] ?? '';
$memo = trim($_POST['memo'] ?? '');

// 入力チェック（見つかった間違いを $errors に貯める）
$errors = [];

if ($owner_name === '' || mb_strlen($owner_name) > 64) {
    $errors[] = 'お名前は1〜64文字で入力してください。';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 128) {
    $errors[] = 'メールアドレスを正しく入力してください。';
}
// 電話番号は任意。入力があれば、数字・ハイフン・+ だけを受け付ける
if ($phone !== '' && !preg_match('/\A[0-9+\-]{1,20}\z/', $phone)) {
    $errors[] = '電話番号は半角の数字とハイフンで入力してください。';
}
if ($dog_name === '' || mb_strlen($dog_name) > 64) {
    $errors[] = '犬の名前は1〜64文字で入力してください。';
}
if ($breed === '' || mb_strlen($breed) > 64) {
    $errors[] = '犬種は1〜64文字で入力してください。';
}
if (!in_array($sex, ['オス', 'メス'], true)) {
    $errors[] = '性別を選択してください。';
}
// 誕生日は任意。入力があれば、実在する日付で、今日までかを確認する
if ($birthday !== '') {
    $d = DateTime::createFromFormat('Y-m-d', $birthday);
    if (!$d || $d->format('Y-m-d') !== $birthday || $birthday > date('Y-m-d')) {
        $errors[] = '誕生日は今日までの正しい日付を入力してください。';
    }
}

// 間違いがあれば、DBに登録せずに内容を表示して止める
if (count($errors) > 0) {
    echo '<!DOCTYPE html><html lang="ja"><head><meta charset="UTF-8"><title>入力エラー</title>';
    echo '<link rel="stylesheet" href="css/style.css"></head><body><main><h2>入力内容を確認してください</h2><ul>';
    foreach ($errors as $error) {
        echo '<li>' . h($error) . '</li>';
    }
    echo '</ul><p><a href="index.php">登録画面に戻る</a></p></main></body></html>';
    exit();
}

// 1. DB接続
$pdo = db_conn();

// 2. SQL作成
$stmt = $pdo->prepare('INSERT INTO gs_dog_table(id, owner_name, email, phone, dog_name, breed, sex, birthday, memo, date)
                        VALUES(NULL, :owner_name, :email, :phone, :dog_name, :breed, :sex, :birthday, :memo, NOW())');
$stmt->bindValue(':owner_name', $owner_name, PDO::PARAM_STR);
$stmt->bindValue(':email', $email, PDO::PARAM_STR);
$stmt->bindValue(':phone', $phone, PDO::PARAM_STR);
$stmt->bindValue(':dog_name', $dog_name, PDO::PARAM_STR);
$stmt->bindValue(':breed', $breed, PDO::PARAM_STR);
$stmt->bindValue(':sex', $sex, PDO::PARAM_STR);
// 誕生日が空のときは NULL（データなし）で登録する
if ($birthday === '') {
    $stmt->bindValue(':birthday', null, PDO::PARAM_NULL);
} else {
    $stmt->bindValue(':birthday', $birthday, PDO::PARAM_STR);
}
$stmt->bindValue(':memo', $memo, PDO::PARAM_STR);

// 3. 実行
try {
    $stmt->execute();
} catch (PDOException $e) {
    exit('SQLError:' . $e->getMessage());
}

// 4. 実行後の処理（登録内容を確認できるように一覧画面へ移動）
header('Location: select.php');
exit();
