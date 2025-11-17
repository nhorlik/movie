<?php ob_start(); ?>

<h2>Kategória szerkesztése</h2>

<form method="POST" action="/category_update/<?= $category['id'] ?>">
    <p><label><strong>Név *</strong><br>
            <input type="text" name="name" value="<?= htmlspecialchars($category['name']) ?>" required
                style="width:400px; padding:8px;">
        </label></p>
    <p><label>Leírás<br>
            <textarea name="description" rows="3"
                style="width:500px; padding:8px;"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>
        </label></p>
    <p>
        <button type="submit"
            style="background:#007cba; color:white; padding:12px 30px; border:none; border-radius:5px;">Frissítés</button>
        <a href="/categories" style="margin-left:15px;">Mégse</a>
    </p>
</form>

<?php
$content = ob_get_clean();
require '../Views/layout.php';
?>