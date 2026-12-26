<?php
// 入力エラーの表示（$errors に内容があるときだけ出す）
if (!empty($errors)): ?>
    <div class="errors" role="alert">
        <p>入力内容を確認してください。</p>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= h($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
