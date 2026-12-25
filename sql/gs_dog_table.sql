-- 飼い主・愛犬の登録アプリ用テーブル
-- 先に phpMyAdmin で DB「gs_dog_db」（utf8mb4_general_ci）を作成し、
-- そのDBを選択した状態でこのファイルをインポートする

CREATE TABLE `gs_dog_table` (
  `id` int(12) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `owner_name` varchar(64) NOT NULL,
  `email` varchar(128) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `dog_name` varchar(64) NOT NULL,
  `breed` varchar(64) NOT NULL,
  `sex` varchar(10) NOT NULL,
  `birthday` date DEFAULT NULL,
  `memo` text NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
