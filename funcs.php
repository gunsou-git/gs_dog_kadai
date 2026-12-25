<?php
// 共通で使う関数をまとめるファイル
require_once('config.php');

// XSS対策：画面に出す値は必ずこの関数を通す
function h($str)
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// DB接続：insert.php と select.php の両方で使うので関数にまとめる
function db_conn()
{
    try {
        $dsn = 'mysql:dbname=' . DB_NAME . ';charset=utf8mb4;host=' . DB_HOST;
        return new PDO($dsn, DB_USER, DB_PASS);
    } catch (PDOException $e) {
        // 公開するときは、詳しいエラー内容を画面に出さないように変える
        exit('DBConnectError:' . $e->getMessage());
    }
}
