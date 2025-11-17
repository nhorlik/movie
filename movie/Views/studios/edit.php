<?php ob_start(); ?>

<h2>Stúdió szerkesztése</h2>

<form method="POST" action="/studio_update/<?= $studio['id'] ?>">
    <p>
        <label><strong>Név *</strong><br>
            <input type="text" name="name" value="<?= htmlspecialchars($studio['name']) ?>" required
                style="width:400px; padding:8px;">
        </label>
    </p>
    <p>
        <label>Alapítás éve<br>
            <input type="number" name="founded_year" value="<?= $studio['founded_year'] ?: '' ?>" min="1800"
                style="width:100px; padding:8px;">
        </label>
    </p>
    <p>
        <label>Ország<br>
            <input type="text" name="country" value="<?= htmlspecialchars($studio['country'] ?? '') ?>"
                style="width:200px; padding:8px;">
        </label>
    </p>

    <p>
        <button type="submit"
            style="background:#007cba; color:white; padding:12px 25px; border:none; border-radius:5px; font-size:16px;">
            Frissítés
        </button>
        <a href="/studios" style="margin-left:15px;">Mégse</a>
    </p>
</form>

<?php
$content = ob_get_clean();
require '../Views/layout.php';
?>