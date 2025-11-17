<?php ob_start(); ?>

<h2>Film lista</h2>

<!-- SZŰRŐ ŰRLAP -->
<form method="GET" action="/" style="margin:20px 0; padding:15px; background:#f9f9f9; border-radius:8px; border:1px solid #ddd;">
    <input type="hidden" name="" value="">

    <label><strong>Stúdió:</strong>
        <select name="studio">
            <option value="">-- Mind --</option>
            <?php foreach ($studios as $s): ?>
                <option value="<?= $s['id'] ?>" <?= (($_GET['studio'] ?? '') == $s['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label style="margin-left:15px;"><strong>Kategória:</strong>
        <select name="category">
            <option value="">-- Mind --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (($_GET['category'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label style="margin-left:15px;"><strong>Színész:</strong>
        <select name="actor">
            <option value="">-- Mind --</option>
            <?php foreach ($actors as $a): ?>
                <option value="<?= $a['id'] ?>" <?= (($_GET['actor'] ?? '') == $a['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($a['full_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label style="margin-left:15px;"><strong>Keresés:</strong>
        <input type="text" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" placeholder="pl. Inception">
    </label>

    <button type="submit" style="margin-left:15px; padding:8px 16px; background:#007cba; color:white; border:none; border-radius:4px; cursor:pointer;">
        Szűrés
    </button>
    <a href="/" style="margin-left:10px; color:#007cba;">Törlés</a>
</form>

<!-- FILM KÁRTYÁK -->
<div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); gap:25px; margin-top:30px;">
    <?php if (empty($movies)): ?>
        <p style="grid-column:1/-1; text-align:center; color:#999; font-size:18px;">
            Nincs találat a megadott szűrőkre.
        </p>
    <?php else: foreach ($movies as $m): ?>
        <div style="border:1px solid #ddd; border-radius:10px; overflow:hidden; background:white; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
            
            <!-- Poszter (ha van) -->
            <?php if ($m['poster_path']): ?>
                <a href="/show/<?= $m['id'] ?>">
                    <img src="/assets/images/<?= $m['poster_path'] ?>" alt="<?= htmlspecialchars($m['title']) ?>"
                         style="width:100%; height:350px; object-fit:cover;">
                </a>
            <?php endif; ?>

            <div style="padding:15px;">
                <h3 style="margin:0 0 10px 0; font-size:20px;">
                    <a href="/show/<?= $m['id'] ?>" style="color:#007cba; text-decoration:none;">
                        <?= htmlspecialchars($m['title']) ?> (<?= $m['release_year'] ?>)
                    </a>
                </h3>

                <p style="margin:8px 0; color:#333;">
                    <strong>Stúdió:</strong> <?= htmlspecialchars($m['studio_name'] ?? ' ') ?>
                </p>
                <p style="margin:8px 0; color:#333;">
                <strong>Rendező:</strong> 
                <?= htmlspecialchars($m['director_name'] ?? 'Ismeretlen rendező') ?>
                 </p>
                <p style="margin:8px 0; color:#333;">
                    <strong>Kategória:</strong> <?= htmlspecialchars($m['category_name'] ?? ' ') ?>
                </p>

                <?php if ($m['average_rating']): ?>
                    <p style="margin:15px 0 5px 0; font-size:18px;">
                        ⭐ <strong><?= number_format((float)$m['average_rating'], 1) ?>/5</strong>
                        <span style="color:#666; font-size:14px;">(<?= $m['rating_count'] ?> értékelés)</span>
                    </p>
                <?php else: ?>
                    <p style="margin:15px 0 5px 0; color:#999; font-style:italic;">Még nincs értékelés</p>
                <?php endif; ?>

                <div style="margin-top:20px; padding-top:15px; border-top:1px solid #eee; text-align:center;">
                    <a href="/edit/<?= $m['id'] ?>" style="color:green; font-weight:bold; margin:0 10px;">
                        Szerkesztés
                    </a>
                    <a href="/delete/<?= $m['id'] ?>"
                       onclick="return confirm('BIZTOSAN törlöd?\n\n<?= htmlspecialchars($m['title']) ?>');"
                       style="color:red; font-weight:bold; margin:0 10px;">
                        Törlés
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; endif; ?>
</div>

<?php
$content = ob_get_clean();
require '../Views/layout.php';
?>