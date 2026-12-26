<?php
require_once('funcs.php');

// POST以外（URLを直接開いたとき）は登録画面に戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

// POSTデータ取得
$owner = [
    'owner_name' => get_text($_POST, 'owner_name'),
    'email' => get_text($_POST, 'email'),
    'phone' => get_text($_POST, 'phone'),
];
$dogs = get_dogs();

// 入力チェック（見つかった間違いを $errors に貯める）
$errors = [];
if ($owner['owner_name'] === '' || mb_strlen($owner['owner_name'], 'UTF-8') > 64) {
    $errors[] = 'お名前は1〜64文字で入力してください。';
}
if (!filter_var($owner['email'], FILTER_VALIDATE_EMAIL) || strlen($owner['email']) > 128) {
    $errors[] = 'メールアドレスを正しく入力してください。';
}
if ($owner['phone'] !== '' && !preg_match('/\A[0-9+\-]{1,20}\z/', $owner['phone'])) {
    $errors[] = '電話番号は半角の数字とハイフンで入力してください。';
}
$errors = array_merge($errors, check_dogs($dogs));

// 間違いがあれば、入力した内容を残したまま登録画面を表示する
if (count($errors) > 0) {
    include('index.php');
    exit();
}

// 1. DB接続
$pdo = db_conn();

try {
    // トランザクション：飼い主と犬の登録を「全部成功」か「全部なし」にする
    $pdo->beginTransaction();

    // 2. SQL作成（飼い主）
    $stmt = $pdo->prepare('INSERT INTO gs_owner_table(id, owner_name, email, phone, date)
                            VALUES(NULL, :owner_name, :email, :phone, NOW())');
    $stmt->bindValue(':owner_name', $owner['owner_name'], PDO::PARAM_STR);
    $stmt->bindValue(':email', $owner['email'], PDO::PARAM_STR);
    $stmt->bindValue(':phone', $owner['phone'], PDO::PARAM_STR);

    // 3. 実行
    $stmt->execute();

    // 今登録した飼い主のidを受け取り、そのidを付けて犬を登録する
    $owner_id = $pdo->lastInsertId();
    insert_dogs($pdo, $owner_id, $dogs);

    $pdo->commit();
} catch (PDOException $e) {
    // 途中で失敗したら、飼い主の登録も取り消す
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    // 1062：メールアドレスの重複（UNIQUE制約違反）
    if (($e->errorInfo[1] ?? 0) === 1062) {
        $errors[] = 'このメールアドレスは登録済みです。犬を増やすときは、一覧の「この飼い主に犬を追加」から登録してください。';
        include('index.php');
        exit();
    }
    db_error('SQLError', $e);
}

// 4. 実行後の処理（一覧の、今登録した飼い主の位置へ移動）
header('Location: select.php#owner-' . $owner_id);
exit();
