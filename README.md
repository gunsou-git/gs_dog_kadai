# わんこ飼い主名簿

犬の飼い主と愛犬の情報を登録し、一覧で確認できるアプリです。
PHP から MySQL へのデータ登録（INSERT）と取得（SELECT）を使っています。

## 主な機能

- 飼い主の登録（お名前・メールアドレス・電話番号）
- 愛犬の登録（名前・犬種・性別・誕生日・メモ）
- 登録情報の一覧表示（件数つき、新しく登録した順）
- 入力チェック（必須項目、メールアドレスの形式、未来の誕生日など）

電話番号・誕生日・メモは任意です。1回の登録につき、飼い主1人と犬1頭を登録します。

## 使用技術

- PHP 8（PDO）
- MySQL
- HTML / CSS

## ファイル構成

```text
gs_dog_kadai/
├── index.php             登録画面
├── insert.php            入力チェックと登録処理
├── select.php            登録情報の確認画面（一覧）
├── funcs.php             共通関数（XSS対策の h()、DB接続の db_conn()）
├── config.php            DBの接続情報
├── css/
│   └── style.css         デザイン
├── sql/
│   └── gs_dog_table.sql  テーブル作成用SQL
└── README.md
```

## 処理の流れ

1. `index.php` のフォームから、入力内容を POST で送信する
2. `insert.php` が内容をチェックし、問題がなければDBに登録する
3. `select.php` に移動し、DBから取得したデータを一覧表示する

## テーブル定義

テーブル名：`gs_dog_table`

| カラム名 | 型 | 内容 | 必須 |
|---|---|---|---|
| id | int(12) | ユニーク値（PRIMARY KEY, AUTO_INCREMENT） | 自動 |
| owner_name | varchar(64) | 飼い主の名前 | ○ |
| email | varchar(128) | メールアドレス | ○ |
| phone | varchar(20) | 電話番号（未入力は空文字） | |
| dog_name | varchar(64) | 犬の名前 | ○ |
| breed | varchar(64) | 犬種 | ○ |
| sex | varchar(10) | 性別（オス／メス） | ○ |
| birthday | date | 誕生日（未入力は NULL） | |
| memo | text | メモ（未入力は空文字） | |
| date | datetime | 登録日時 | 自動 |

## ローカルでの動かし方（XAMPP）

1. このフォルダを `htdocs/php/` に置く
2. XAMPP で Apache と MySQL を起動する
3. phpMyAdmin で、DB `gs_dog_db`（照合順序：`utf8mb4_general_ci`）を作成する
4. `gs_dog_db` を選択し、`sql/gs_dog_table.sql` をインポートする
5. `http://localhost/php/gs_dog_kadai/index.php` を開く

別の環境で動かすときは、`config.php` の接続情報だけを書き換えてください。
本番のパスワードを書いた `config.php` は、GitHub に上げないでください。

## 工夫した点

- **SQLインジェクション対策**：プレースホルダと `bindValue` を使い、入力値がSQL文の一部として実行されないようにした
- **XSS対策**：DBから取得した値は、すべて `h()` を通してから表示した
- **入力チェック**：ブラウザ側だけでなく、`insert.php` でも確認するようにした
- **共通化**：DB接続を関数にまとめ、接続情報を1つのファイルで管理した

## 注意点

一覧画面にはログイン機能がなく、URLを知っている人は誰でも登録情報を見られます。
公開サーバーに置く場合は、架空のデータだけを使うか、Basic認証などで閲覧を制限してください。

## 今後追加したい機能

- ログイン機能（本人や管理者だけが登録情報を見られるようにする）
- 登録内容の編集・削除
- 1人の飼い主に複数の犬を登録できるようにする（テーブルの分割）
