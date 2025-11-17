<?php ob_start(); ?>

<div style="max-width:900px; margin:20px auto; font-family:Arial, sans-serif;">
    <h2 style="margin-bottom:10px;">
        <?= htmlspecialchars($movie['title']) ?> (
        <?= $movie['release_year'] ?>)
    </h2>

    <div style="background:#f9f9f9; padding:20px; border-radius:8px; border-left:5px solid #007cba;">
        <p><strong>Stúdió:</strong>
            <?= htmlspecialchars($movie['studio_name']) ?>
        </p>
        <p><strong>Rendező:</strong>
            <?= htmlspecialchars($movie['director_name']) ?>
        </p>
        <p><strong>Kategória:</strong>
            <?= htmlspecialchars($movie['category_name']) ?>
        </p>
        <p><strong>Korhatár:</strong>
            <?= $movie['age_rating'] ?>
        </p>
        <p><strong>Nyelv:</strong>
            <?= $movie['language'] ?>
            <?= $movie['is_subtitled'] ? '(feliratos)' : '' ?>
        </p>

        <p style="margin-top:15px;"><strong>Leírás:</strong><br>
            <?= nl2br(htmlspecialchars($movie['synopsis'] ?? 'Nincs leírás.')) ?>
        </p>
    </div>

    <!-- Trailer -->
    <?php if ($movie['trailer_url']): ?>
        <h3 style="margin-top:30px;">Trailer</h3>
        <div
            style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.2);">
            <iframe style="position:absolute; top:0; left:0; width:100%; height:100%;"
                src="<?= str_replace('watch?v=', 'embed/', $movie['trailer_url']) ?>" frameborder="0"
                allowfullscreen></iframe>
        </div>
    <?php endif; ?>

    <!-- Értékelések -->
    <div style="margin-top:40px;">
        <h3>Értékelések</h3>

        <?php if ($average): ?>
            <p style="font-size:24px; margin:10px 0;">
                Átlag: <strong>
                    <?= number_format($average, 1) ?>/5
                </strong>
                <small style="color:#666;">(
                    <?= count($ratings) ?> értékelés)
                </small>
            </p>
        <?php else: ?>
            <p style="color:#999; font-style:italic;">Még nincs értékelés.</p>
        <?php endif; ?>

        <!-- Új értékelés űrlap -->
        <?php if (!$hasRated): ?>
            <div style="margin:30px 0; padding:20px; background:#f8f9fa; border-radius:8px; border:1px solid #eee;">
    <h3>Értékeld a filmet!</h3>

    <form method="POST" action="/rate/<?= $movie['id'] ?>" style="margin-top:15px;">
        <div style="margin-bottom:15px;">
            <label><strong>Értékelés:</strong></label><br>
            <?php for ($i = 5; $i >= 1; $i--): ?>
                <label style="font-size:24px; cursor:pointer; margin-right:5px;">
                    <input type="radio" name="rating" value="<?= $i ?>" required style="display:none;">
                    <span style="color:#bbb; transition:all 0.2s;">★</span>
                </label>
            <?php endfor; ?>
            <span style="margin-left:10px; color:#666;">(kattints a csillagra)</span>
        </div>

        <div style="margin-bottom:15px;">
            <label><strong>Megjegyzés (opcionális):</strong></label><br>
            <textarea name="comment" rows="3" style="width:100%; max-width:600px; padding:10px; border-radius:4px; border:1px solid #ccc;"></textarea>
        </div>

        <button type="submit" style="padding:10px 20px; background:#e67e22; color:white; border:none; border-radius:4px; font-size:16px; cursor:pointer;">
            Értékelés küldése
        </button>
    </form>
</div>

<!-- Kis JS a csillagok szép hover effektjéhez (opcionális, de nagyon király) -->
<script>
document.querySelectorAll('input[name="rating"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const labels = this.closest('div').querySelectorAll('span');
        labels.forEach((span, idx) => {
            span.style.color = (idx >= 5 - this.value) ? '#e67e22' : '#bbb';
        });
    });
});
</script>
        <?php else: ?>
            <p style="color:green; font-weight:bold;">Már értékelted ezt a filmet!</p>
        <?php endif; ?>

        <!-- Meglévő értékelések listája -->
        <?php if (!empty($ratings)): ?>
            <div style="margin-top:20px;">
                <?php foreach ($ratings as $r): ?>
                    <div style="border-bottom:1px solid #eee; padding:10px 0;">
                        <strong>
                            <?= str_repeat('⭐', $r['rating']) ?> (
                            <?= $r['rating'] ?>/5)
                        </strong>
                        <small style="color:#666;"> –
                            <?= date('Y.m.d H:i', strtotime($r['created_at'])) ?>
                        </small>
                        <?php if ($r['comment']): ?>
                            <p style="margin:8px 0 0 0; font-style:italic; color:#444;">
                                „
                                <?= htmlspecialchars($r['comment']) ?>”
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <p style="margin-top:40px;">
        <a href="/" style="color:#007cba; text-decoration:none;">← Vissza a filmekhez</a>
    </p>
</div>

<?php
$content = ob_get_clean();
require '../Views/layout.php';
?>