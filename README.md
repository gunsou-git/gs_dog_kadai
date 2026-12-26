# わんこ飼い主名簿 v2

犬の飼い主と愛犬の情報を登録し、一覧で確認できるアプリです。
1人の飼い主に、複数の犬を登録できます。

## 前の版からの変更点

前の版（`gs_dog_kadai`）では、1回の登録につき飼い主1人と犬1頭を、1つのテーブルに保存していました。
v2 では飼い主と犬のテーブルを分け、1人の飼い主に複数の犬を登録できるようにしました。

| | 前の版 | v2 |
|---|---|---|
| テーブル | `gs_dog_table` | `gs_owner_table`、`gs_pet_table` |
| 1人の飼い主に登録できる犬 | 1頭（増やすには飼い主の情報も再入力） | 複数（あとから追加もできる） |
| 入力エラー時 | 登録画面に戻って修正 | 入力した内容を残したまま修正できる |

## デモ

https://gunsou.sakura.ne.jp/gs_dog_kadai_v2/index.php

※誰でも閲覧できるため、本物の個人情報は入力しないでください。

## 主な機能

- 飼い主と犬の同時登録（犬は「＋ 犬をもう1頭追加する」で、一度に10頭まで）
- 登録済みの飼い主への犬の追加
- 飼い主ごとにまとめた一覧表示（人数・頭数つき）
- 入力チェック（間違いがあっても、入力した内容は消えない）
- 同じメールアドレスの二重登録の防止

## 使用技術

- PHP（PDO）
- MySQL
- HTML / CSS / JavaScript

## ファイル構成

```text
gs_dog_kadai_v2/
├── index.php        登録画面（飼い主＋犬）
├── insert.php       登録処理（飼い主＋犬）
├── dog_add.php      犬の追加画面（登録済みの飼い主用）
├── dog_insert.php   犬の追加処理
├── select.php       登録情報の一覧
├── dog_fields.php   犬の入力欄（index.php と dog_add.php で共通）
├── errors.php       入力エラーの表示（共通）
├── funcs.php        共通関数
├── config.php       DBの接続情報
├── css/style.css    デザイン
├── js/dogs.js       犬の入力欄を増やす・減らす
├── sql/
│   ├── 01_create_tables.sql   テーブル作成
│   └── 02_copy_old_data.sql   前の版のデータのコピー（必要な場合だけ）
└── README.md
```

## 処理の流れ

### 飼い主と犬を登録する

1. `index.php` で、飼い主と犬（1〜10頭）の情報を入力する
2. `insert.php` が内容をチェックする
3. 飼い主を `gs_owner_table` に登録し、発行された `id` を受け取る
4. その `id` を `owner_id` に入れて、犬を1頭ずつ `gs_pet_table` に登録する
5. `select.php` で、2つのテーブルを JOIN して飼い主ごとに表示する

### 登録済みの飼い主に犬を追加する

1. 一覧の「この飼い主に犬を追加」から `dog_add.php` を開く
2. `dog_insert.php` が内容をチェックし、犬だけを登録する

## テーブル設計

飼い主と犬を別のテーブルに分け、犬の `owner_id` に飼い主の `id` を入れてつなげています（1対多）。

```text
gs_owner_table（飼い主）  1 ─── 多  gs_pet_table（犬）
        id        ←──────────  owner_id
```

### gs_owner_table

| カラム名 | 型 | 内容 |
|---|---|---|
| id | int | ユニーク値（PRIMARY KEY, AUTO_INCREMENT） |
| owner_name | varchar(64) | 飼い主の名前 |
| email | varchar(128) | メールアドレス（UNIQUE） |
| phone | varchar(20) | 電話番号（任意） |
| date | datetime | 登録日時 |

### gs_pet_table

| カラム名 | 型 | 内容 |
|---|---|---|
| id | int | ユニーク値（PRIMARY KEY, AUTO_INCREMENT） |
| owner_id | int | 飼い主の id（FOREIGN KEY） |
| dog_name | varchar(64) | 犬の名前 |
| breed | varchar(64) | 犬種 |
| sex | varchar(10) | 性別（オス／メス） |
| birthday | date | 誕生日（任意。未入力は NULL） |
| memo | text | メモ（任意） |
| date | datetime | 登録日時 |

## ローカルでの動かし方（XAMPP）

1. このフォルダを `htdocs/php/` に置く
2. phpMyAdmin で、DB `gs_dog_db`（照合順序：`utf8mb4_general_ci`）を作成する
3. `gs_dog_db` を選択し、`sql/01_create_tables.sql` をインポートする
4. `http://localhost/php/gs_dog_kadai_v2/index.php` を開く

別の環境で動かすときは、`config.php` だけを書き換えてください。
本番のパスワードを書いた `config.php` は、GitHub に上げないでください。

## 工夫した点

- **テーブルの分割**：犬が増えても、飼い主の情報を何度も登録しなくて済むようにした
- **トランザクション**：飼い主と犬の登録を1つの処理にまとめ、途中で失敗したらすべて取り消すようにした
- **SQLインジェクション対策**：プレースホルダと `bindValue` を使った
- **XSS対策**：登録された値は、すべて `h()` を通してから表示した
- **エラー表示の切り替え**：公開用の設定では、エラーの詳しい内容を画面に出さないようにした

## 注意点

ログイン機能がないため、URLを知っている人は誰でも、登録情報を見たり犬を追加したりできます。
架空のデータだけを使ってください。

## 今後追加したい機能

- ログイン機能（本人だけが自分の情報を見て、犬を追加できるようにする）
- 登録内容の編集・削除
