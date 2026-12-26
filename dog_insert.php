<?php
require_once('funcs.php');

// POST以外（URLを直接開いたとき）は一覧画面に戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: select.php');
    exit();
}

// 1. DB接続（あわせて、送られてきたidの飼い主が本当にいるかを確認する）
$pdo = db_conn();
$owner = find_owner($pdo, get_text($_POST, 'owner_id'));

// POSTデータ取得と入力チェック
$dogs = get_dogs();
$errors = check_dogs($dogs);
if (count($errors) > 0) {
    include('dog_add.php');
    exit();
}

// 2. SQL作成と 3. 実行（insert_dogs の中で行う）
try {
    $pdo->beginTransaction();
    insert_dogs($pdo, $owner['id'], $dogs);
    $pdo->commit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    db_error('SQLError', $e);
}

// 4. 実行後の処理
header('Location: select.php#owner-' . $owner['id']);
exit();
