<?php ob_start(); ?>

<?php if (isset($_SESSION['message'])): ?>
    <div style="background:green; color:white; padding:15px; margin:15px 0; border-radius:5px;">
        <?= $_SESSION['message'] ?>
    </div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div style="background:red; color:white; padding:15px; margin:15px 0; border-radius:5px;">
        <?= $_SESSION['error'] ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>
<h2>Filmstúdiók</h2>

<p><a href="/studio_create"
        style="background:#007cba; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;">
        + Új stúdió hozzáadása
    </a></p>

<?php if (empty($studios)): ?>
    <p>Még nincs egy stúdió sem.</p>
<?php else: ?>
    <table style="width:100%; border-collapse:collapse; margin-top:15px;">
        <thead style="background:#f0f0f0;">
            <tr>
                <th style="padding:10px; text-align:left;">ID</th>
                <th style="padding:10px; text-align:left;">Név</th>
                <th style="padding:10px; text-align:left;">Alapítás</th>
                <th style="padding:10px; text-align:left;">Ország</th>
                <th style="padding:10px; text-align:left;">Műveletek</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($studios as $s): ?>
                <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:10px;">
                        <?= $s['id'] ?>
                    </td>
                    <td style="padding:10px;"><strong>
                            <?= htmlspecialchars($s['name']) ?>
                        </strong></td>
                    <td style="padding:10px;">
                        <?= $s['founded_year'] ?: '–' ?>
                    </td>
                    <td style="padding:10px;">
                        <?= htmlspecialchars($s['country'] ?? '–') ?>
                    </td>
                    <td style="padding:10px;">
                        <a href="/studio_edit/<?= $s['id'] ?>" style="color:green; margin-right:15px;">Szerkesztés</a>
                        <a href="/studio_delete/<?= $s['id'] ?>"
                            onclick="return confirm('Biztosan törlöd a(z) <?= htmlspecialchars($s['name']) ?> stúdiót?\n\nFIGYELEM: Ha van filmje, nem törölhető!');"
                            style="color:red;">Törlés</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php
$content = ob_get_clean();
require '../Views/layout.php';
?>