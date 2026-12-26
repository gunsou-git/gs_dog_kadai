<?php
// 共通で使う関数をまとめるファイル
require_once('config.php');
date_default_timezone_set('Asia/Tokyo');

// 1回の送信で登録できる犬の数
define('MAX_DOGS', 10);

// XSS対策：画面に出す値は必ずこの関数を通す
function h($str)
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// DBのエラーを表示して処理を止める（公開用では詳しい内容を出さない）
function db_error($label, $e)
{
    if (SHOW_ERROR) {
        exit($label . ':' . h($e->getMessage()));
    }
    error_log($label . ':' . $e->getMessage());
    exit($label . '：エラーが発生しました（番号：' . h($e->getCode()) . '）');
}

// DB接続
function db_conn()
{
    try {
        $dsn = 'mysql:dbname=' . DB_NAME . ';charset=utf8mb4;host=' . DB_HOST;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        // SQLが失敗したら例外を投げる設定（PHP 8 では初期設定と同じ）
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        db_error('DBConnectError', $e);
    }
}

// 送信されたデータから1項目を取り出し、前後の空白を取り除く
function get_text($data, $key)
{
    if (!isset($data[$key]) || !is_string($data[$key])) {
        return '';
    }
    return trim($data[$key]);
}

// 送信された犬の情報（複数頭）を、扱いやすい配列に整える
function get_dogs()
{
    $dogs = [];
    $posted = $_POST['dogs'] ?? [];
    if (!is_array($posted)) {
        return $dogs;
    }
    foreach ($posted as $dog) {
        $dogs[] = [
            'dog_name' => get_text($dog, 'dog_name'),
            'breed' => get_text($dog, 'breed'),
            'sex' => get_text($dog, 'sex'),
            'birthday' => get_text($dog, 'birthday'),
            'memo' => get_text($dog, 'memo'),
        ];
    }
    return $dogs;
}

// 犬の情報の入力チェック（見つかった間違いを配列で返す）
function check_dogs($dogs)
{
    $errors = [];

    if (count($dogs) === 0) {
        $errors[] = '犬を1頭以上入力してください。';
    }
    if (count($dogs) > MAX_DOGS) {
        $errors[] = '一度に登録できる犬は' . MAX_DOGS . '頭までです。';
    }

    foreach ($dogs as $i => $dog) {
        $label = ($i + 1) . '頭目：';

        if ($dog['dog_name'] === '' || mb_strlen($dog['dog_name'], 'UTF-8') > 64) {
            $errors[] = $label . '犬の名前は1〜64文字で入力してください。';
        }
        if ($dog['breed'] === '' || mb_strlen($dog['breed'], 'UTF-8') > 64) {
            $errors[] = $label . '犬種は1〜64文字で入力してください。';
        }
        if (!in_array($dog['sex'], ['オス', 'メス'], true)) {
            $errors[] = $label . '性別を選択してください。';
        }
        // 誕生日は任意。入力があれば、実在する日付で、今日までかを確認する
        if ($dog['birthday'] !== '') {
            $d = DateTime::createFromFormat('Y-m-d', $dog['birthday']);
            if (!$d || $d->format('Y-m-d') !== $dog['birthday'] || $dog['birthday'] > date('Y-m-d')) {
                $errors[] = $label . '誕生日は今日までの正しい日付を入力してください。';
            }
        }
        if (mb_strlen($dog['memo'], 'UTF-8') > 1000) {
            $errors[] = $label . 'メモは1000文字以内で入力してください。';
        }
    }
    return $errors;
}

// 犬をまとめて登録する（$owner_id：どの飼い主の犬か）
function insert_dogs($pdo, $owner_id, $dogs)
{
    $stmt = $pdo->prepare('INSERT INTO gs_pet_table(id, owner_id, dog_name, breed, sex, birthday, memo, date)
                            VALUES(NULL, :owner_id, :dog_name, :breed, :sex, :birthday, :memo, NOW())');

    // SQLの準備は1回だけ。値を入れ替えながら、犬の数だけ実行する
    foreach ($dogs as $dog) {
        $stmt->bindValue(':owner_id', $owner_id, PDO::PARAM_INT);
        $stmt->bindValue(':dog_name', $dog['dog_name'], PDO::PARAM_STR);
        $stmt->bindValue(':breed', $dog['breed'], PDO::PARAM_STR);
        $stmt->bindValue(':sex', $dog['sex'], PDO::PARAM_STR);
        // 誕生日が空のときは NULL（データなし）で登録する
        if ($dog['birthday'] === '') {
            $stmt->bindValue(':birthday', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':birthday', $dog['birthday'], PDO::PARAM_STR);
        }
        $stmt->bindValue(':memo', $dog['memo'], PDO::PARAM_STR);
        $stmt->execute();
    }
}

// idで飼い主を1人取り出す（見つからなければ処理を止める）
function find_owner($pdo, $owner_id)
{
    try {
        $stmt = $pdo->prepare('SELECT * FROM gs_owner_table WHERE id = :id');
        $stmt->bindValue(':id', (int)$owner_id, PDO::PARAM_INT);
        $stmt->execute();
    } catch (PDOException $e) {
        db_error('SQLError', $e);
    }

    $owner = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$owner) {
        exit('飼い主が見つかりません。<a href="select.php">一覧に戻る</a>');
    }
    return $owner;
}
