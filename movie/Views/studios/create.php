<?php ob_start(); ?>

<h2>Új stúdió hozzáadása</h2>

<form method="POST" action="/studio_store">
    <p>
        <label><strong>Név *</strong><br>
            <input type="text" name="name" required style="width:400px; padding:8px;">
        </label>
    </p>
    <p>
        <label>Alapítás éve<br>
            <input type="number" name="founded_year" min="1800" max="<?= date('Y') + 10 ?>"
                style="width:100px; padding:8px;">
        </label>
    </p>
    <p>
        <label>Ország<br>
            <input type="text" name="country" placeholder="pl. USA" style="width:200px; padding:8px;">
        </label>
    </p>

    <p>
        <button type="submit"
            style="background:#007cba; color:white; padding:12px 25px; border:none; border-radius:5px; font-size:16px;">
            Mentés
        </button>
        <a href="/studios" style="margin-left:15px;">Mégse</a>
    </p>
</form>

<?php
$content = ob_get_clean();
require '../Views/layout.php';
?>