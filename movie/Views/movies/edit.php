<?php ob_start(); ?>

<h2>Film szerkesztése:
    <?= htmlspecialchars($movie['title']) ?>
</h2>

<form method="POST" action="/update/<?= $movie['id'] ?>" enctype="multipart/form-data">
    <!-- Ugyanaz az űrlap, mint a create-nál, csak value-kkal feltöltve -->
    <label>Cím: <input type="text" name="title" value="<?= htmlspecialchars($movie['title']) ?>"
            required></label><br><br>
    <label>Év: <input type="number" name="release_year" value="<?= $movie['release_year'] ?>" required></label><br><br>

    <label>Stúdió:
        <select name="studio_id" required>
            <?php foreach ($studios as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $s['id'] == $movie['studio_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label><br><br>

    <label>Rendező:
        <select name="director_id" required>
            <?php foreach ($directors as $d): ?>
                <option value="<?= $d['id'] ?>" <?= $d['id'] == $movie['director_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($d['full_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label><br><br>

    <label>Kategória:
        <select name="category_id" required>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $c['id'] == $movie['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label><br><br>

    <label>Korhatár:
        <select name="age_rating" required>
            <?php foreach (['G', 'PG', 'PG-13', 'R', 'NC-17', 'NR'] as $r): ?>
                <option value="<?= $r ?>" <?= $r == $movie['age_rating'] ? 'selected' : '' ?>><?= $r ?></option>
            <?php endforeach; ?>
        </select>
    </label><br><br>

    <label>Nyelv: <input type="text" name="language" value="<?= htmlspecialchars($movie['language']) ?>"
            required></label><br><br>
    <label>Feliratos: <input type="checkbox" name="is_subtitled" value="1" <?= $movie['is_subtitled'] ? 'checked' : '' ?>></label><br><br>

    <label>Leírás:<br>
        <textarea name="synopsis" rows="5"
            style="width:100%;"><?= htmlspecialchars($movie['synopsis'] ?? '') ?></textarea>
    </label><br><br>

    <label>Poszter cseréje: <input type="file" name="poster" accept="image/*"></label>
    <?php if ($movie['poster_path']): ?>
        <p>Jelenlegi: <img src="/assets/images/<?= $movie['poster_path'] ?>" width="150"></p>
    <?php endif; ?><br>

    <label>Trailer URL: <input type="url" name="trailer_url"
            value="<?= htmlspecialchars($movie['trailer_url'] ?? '') ?>"></label><br><br>

    <h3>Színészek (aktuálisak törölhetők, újak hozzáadhatók)</h3>
    <div id="actors-list">
        <?php foreach ($movieActors as $i => $ma): ?>
            <div style="margin:10px 0; padding:10px; background:#f9f9f9;">
                <select name="actors[<?= $i ?>][actor_id]" required>
                    <?php foreach ($actors as $a): ?>
                        <option value="<?= $a['id'] ?>" <?= $a['id'] == $ma['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="actors[<?= $i ?>][character_name]"
                    value="<?= htmlspecialchars($ma['character_name'] ?? '') ?>" placeholder="Karakter">
                <label><input type="checkbox" name="actors[<?= $i ?>][is_lead_role]" value="1" <?= $ma['is_lead_role'] ? 'checked' : '' ?>> Főszerep</label>
            </div>
        <?php endforeach; ?>
    </div>
    <button type="button" onclick="addActorRow()">+ Új színész</button><br><br>

    <button type="submit" style="padding:12px 30px; font-size:18px; background:#007cba; color:white;">Frissítés</button>
    <a href="/">Mégse</a>
</form>

<script>
    let actorIndex = <?= count($movieActors) ?>;
    function addActorRow() {
        const div = document.createElement('div');
        div.style = 'margin:10px 0; padding:10px; background:#f0f0f0;';
        div.innerHTML = `
        <select name="actors[${actorIndex}][actor_id]" required>
            <?php foreach ($actors as $a): ?>
                    <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['full_name']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="actors[${actorIndex}][character_name]" placeholder="Karakter">
        <label><input type="checkbox" name="actors[${actorIndex}][is_lead_role]" value="1"> Főszerep</label>
        <button type="button" onclick="this.parentElement.remove()" style="margin-left:10px; color:red;">Töröl</button>
    `;
        document.getElementById('actors-list').appendChild(div);
        actorIndex++;
    }
</script>

<?php
$content = ob_get_clean();
require '../Views/layout.php';
?>