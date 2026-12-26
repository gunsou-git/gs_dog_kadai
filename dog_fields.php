<?php
// 犬の入力欄（index.php と dog_add.php の両方で読み込む）

// 1頭分の入力欄を表示する。$i は何番目の犬か（0から数える）
function show_dog_fields($i, $dog)
{
?>
    <fieldset class="dog">
        <legend>愛犬 <span class="dog-number"><?= is_int($i) ? $i + 1 : '' ?></span></legend>

        <label>犬の名前
            <input type="text" name="dogs[<?= $i ?>][dog_name]" maxlength="64" value="<?= h($dog['dog_name'] ?? '') ?>" required>
        </label>

        <label>犬種
            <input type="text" name="dogs[<?= $i ?>][breed]" maxlength="64" placeholder="例：柴犬、ミックス" value="<?= h($dog['breed'] ?? '') ?>" required>
        </label>

        <label>性別
            <select name="dogs[<?= $i ?>][sex]" required>
                <option value="">選択してください</option>
                <?php foreach (['オス', 'メス'] as $sex): ?>
                    <option value="<?= $sex ?>" <?= ($dog['sex'] ?? '') === $sex ? 'selected' : '' ?>><?= $sex ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>誕生日（任意）
            <input type="date" name="dogs[<?= $i ?>][birthday]" max="<?= date('Y-m-d') ?>" value="<?= h($dog['birthday'] ?? '') ?>">
        </label>

        <label>メモ（任意）
            <textarea name="dogs[<?= $i ?>][memo]" rows="3" maxlength="1000" placeholder="性格、好きなことなど"><?= h($dog['memo'] ?? '') ?></textarea>
        </label>

        <button type="button" class="sub remove-dog">この犬の入力欄を消す</button>
    </fieldset>
<?php
}

// 最初は1頭分。入力エラーで戻ったときは、入力済みの犬をすべて表示する
if (empty($dogs)) {
    $dogs = [[]];
}
?>
<div id="dogs" data-max="<?= MAX_DOGS ?>">
    <?php foreach (array_slice($dogs, 0, MAX_DOGS) as $i => $dog) {
        show_dog_fields($i, $dog);
    } ?>
</div>

<!-- 犬を追加するときのひな形（画面には表示されない）。__NO__ は js/dogs.js が番号に置き換える -->
<template id="dog-template">
    <?php show_dog_fields('__NO__', []); ?>
</template>

<button type="button" class="sub" id="add-dog">＋ 犬をもう1頭追加する</button>
<script src="js/dogs.js" defer></script>
