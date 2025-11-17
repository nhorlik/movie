<?php ob_start(); ?>

<?php if (isset($_SESSION['message'])): ?>
    <div style="background:#d4edda; color:#155724; padding:15px; margin:15px 0; border-radius:8px;">
        <?= htmlspecialchars($_SESSION['message']) ?>
    </div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div style="background:#f8d7da; color:#721c24; padding:15px; margin:15px 0; border-radius:8px;">
        <?= htmlspecialchars($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<h2>Rendezők</h2>

<a href="/director_create"
    style="background:#007cba; color:white; padding:12px 20px; text-decoration:none; border-radius:5px; font-size:16px;">
    + Új rendező hozzáadása
</a>

<table style="width:100%; margin-top:20px; border-collapse:collapse;">
    <tr style="background:#f0f0f0;">
        <th style="padding:12px; text-align:left;">ID</th>
        <th style="padding:12px; text-align:left;">Név</th>
        <th style="padding:12px; text-align:left;">Születési dátum</th>
        <th style="padding:12px; text-align:left;">Nemzetiség</th>
        <th style="padding:12px; text-align:left;">Műveletek</th>
    </tr>
    <?php foreach ($directors as $d): ?>
        <tr style="border-bottom:1px solid #ddd;">
            <td style="padding:12px;">
                <?= $d['id'] ?>
            </td>
            <td style="padding:12px;"><strong>
                    <?= htmlspecialchars($d['full_name']) ?>
                </strong></td>
            <td style="padding:12px;">
                <?= $d['birth_date'] ?: '–' ?>
            </td>
            <td style="padding:12px;">
                <?= htmlspecialchars($d['nationality'] ?? '–') ?>
            </td>
            <td style="padding:12px;">
                <!-- EZ A FONTOS: tiszta URL-ek, NEM action=... -->
                <a href="/director_edit/<?= $d['id'] ?>" style="color:green; margin-right:15px;">Szerkesztés</a>
                <a href="/director_delete/<?= $d['id'] ?>"
                    onclick="return confirm('Biztosan törlöd ezt a rendezőt?\n<?= htmlspecialchars($d['full_name']) ?>');"
                    style="color:red;">Törlés</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php
$content = ob_get_clean();
require '../Views/layout.php';
?>