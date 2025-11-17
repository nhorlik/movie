<?php ob_start(); ?>

<h2>Minden értékelés</h2>

<?php if (isset($_SESSION['message'])): ?>
    <p style="color:green; font-weight:bold; padding:10px; background:#d4edda; border-radius:5px;">
        <?= $_SESSION['message'] ?? '' ?>
    </p>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<table border="1" cellpadding="8" cellspacing="0" style="width:100%; margin-top:20px; border-collapse:collapse;">
    <thead style="background:#f0f0f0;">
        <tr>
            <th>ID</th>
            <th>Film</th>
            <th>Értékelés</th>
            <th>Megjegyzés</th>
            <th>Dátum</th>
            <th>Művelet</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($ratings)): ?>
            <tr>
                <td colspan="6" style="text-align:center; color:#999; padding:20px;">
                    Még nincs egyetlen értékelés sem.
                </td>
            </tr>
        <?php else: foreach ($ratings as $r): ?>
            <tr>
                <td><?= $r['id'] ?></td>
                <td>
                    <a href="/show/<?= $r['movie_id'] ?>">
                        <?= htmlspecialchars($r['title'] ?? 'Ismeretlen film') ?>
                    </a>
                </td>
                <td>
                    <strong style="color:#e67e22;">
                        <?= str_repeat('★', $r['rating']) ?>
                    </strong>
                    (<?= $r['rating'] ?>/5)
                </td>
                <td>
                    <?= nl2br(htmlspecialchars($r['comment'] ?? '-')) ?>
                </td>
                <td>
                    <?= date('Y.m.d H:i', strtotime($r['created_at'])) ?>
                </td>
                <td>
                    <a href="/rating_delete/<?= $r['id'] ?>"
                       onclick="return confirm('Biztosan törlöd ezt az értékelést?');"
                       style="color:red; font-weight:bold;">
                        Törlés
                    </a>
                </td>
            </tr>
        <?php endforeach; endif; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
require '../Views/layout.php';
?>