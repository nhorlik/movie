<?php ob_start(); ?>

<h2>Új színész</h2>

<form method="POST" action="/actor_store">
    <p><label><strong>Keresztnév *</strong><br>
            <input type="text" name="first_name" required style="width:300px; padding:8px;">
        </label></p>
    <p><label><strong>Vezetéknév *</strong><br>
            <input type="text" name="last_name" required style="width:300px; padding:8px;">
        </label></p>
    <p><label>Születési dátum<br>
            <input type="date" name="birth_date" style="padding:8px;">
        </label></p>
    <p><label>Nemzetiség<br>
            <input type="text" name="nationality" style="width:200px; padding:8px;">
        </label></p>

    <p>
        <button type="submit"
            style="background:#007cba; color:white; padding:12px 30px; border:none; border-radius:5px;">Mentés</button>
        <a href="/actors" style="margin-left:15px;">Mégse</a>
    </p>
</form>

<?php
$content = ob_get_clean();
require '../Views/layout.php';
?>