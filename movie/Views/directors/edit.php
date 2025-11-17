<?php ob_start(); ?>

<h2>Rendező szerkesztése</h2>

<form method="POST" action="/director_update/<?= $director['id'] ?>">
    <p>
        <label><strong>Keresztnév *</strong><br>
            <input type="text" name="first_name" value="<?= htmlspecialchars($director['first_name']) ?>" required
                style="width:300px; padding:8px;">
        </label>
    </p>
    <p>
        <label><strong>Vezetéknév *</strong><br>
            <input type="text" name="last_name" value="<?= htmlspecialchars($director['last_name']) ?>" required
                style="width:300px; padding:8px;">
        </label>
    </p>
    <p>
        <label>Születési dátum<br>
            <input type="date" name="birth_date" value="<?= $director['birth_date'] ?: '' ?>" style="padding:8px;">
        </label>
    </p>
    <p>
        <label>Nemzetiség<br>
            <input type="text" name="nationality" value="<?= htmlspecialchars($director['nationality'] ?? '') ?>"
                style="width:200px; padding:8px;">
        </label>
    </p>

    <p>
        <button type="submit"
            style="background:#007cba; color:white; padding:12px 30px; border:none; border-radius:5px; font-size:16px;">
            Frissítés
        </button>
        <a href="/directors" style="margin-left:15px; color:#666;">Mégse</a>
    </p>
</form>

<?php
$content = ob_get_clean();
require '../Views/layout.php';
?>