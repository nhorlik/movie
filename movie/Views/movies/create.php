<?php ob_start(); ?>

<h2>Új film hozzáadása</h2>

<form method="POST" action="/store" enctype="multipart/form-data">
    <table style="width:100%;">
        <tr>
            <td><strong>Cím</strong></td>
            <td><input type="text" name="title" required style="width:100%;"></td>
        </tr>
        <tr>
            <td><strong>Kiadás éve</strong></td>
            <td><input type="number" name="release_year" min="1900" max="<?= date('Y') + 5 ?>" required></td>
        </tr>

        <tr>
            <td><strong>Stúdió</strong></td>
            <td>
                <select name="studio_id" required>
                    <?php foreach ($studios as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>

        <tr>
            <td><strong>Rendező</strong></td>
            <td>
                <select name="director_id" required>
                    <?php foreach ($directors as $d): ?>
                        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>

        <tr>
            <td><strong>Kategória</strong></td>
            <td>
                <select name="category_id" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>

        <tr>
            <td><strong>Korhatár</strong></td>
            <td>
                <select name="age_rating" required>
                    <option value="G">G</option>
                    <option value="PG">PG</option>
                    <option value="PG-13" selected>PG-13</option>
                    <option value="R">R</option>
                    <option value="NC-17">NC-17</option>
                    <option value="NR">NR</option>
                </select>
            </td>
        </tr>

        <tr>
            <td><strong>Nyelv</strong></td>
            <td><input type="text" name="language" value="English" required></td>
        </tr>
        <tr>
            <td><strong>Feliratos?</strong></td>
            <td><input type="checkbox" name="is_subtitled" value="1"></td>
        </tr>

        <tr>
            <td><strong>Leírás</strong></td>
            <td><textarea name="synopsis" rows="4" style="width:100%;"></textarea></td>
        </tr>

        <tr>
            <td><strong>Poszter</strong></td>
            <td><input type="file" name="poster" accept="image/*"></td>
        </tr>
        <tr>
            <td><strong>Trailer URL (YouTube)</strong></td>
            <td><input type="url" name="trailer_url" placeholder="https://www.youtube.com/watch?v=..."></td>
        </tr>
    </table>

    <hr>
    <h3>Színészek</h3>
    <div id="actors-list"></div>
    <button type="button" onclick="addActorRow()">+ Színész hozzáadása</button>

    <hr>
    <button type="submit"
        style="padding:12px 30px; font-size:18px; background:#007cba; color:white; border:none; border-radius:6px;">
        Film mentése
    </button>
    <a href="/">Mégse</a>
</form>

<script>
    let actorCount = 0;
    function addActorRow() {
        const container = document.getElementById('actors-list');
        const div = document.createElement('div');
        div.style.margin = '10px 0';
        div.innerHTML = `
        <select name="actors[${actorCount}][actor_id]" required>
            <?php foreach ($actors as $a): ?>
                        <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['full_name']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="actors[${actorCount}][character_name]" placeholder="Karakter neve">
        <label><input type="checkbox" name="actors[${actorCount}][is_lead_role]" value="1"> Főszerep</label>
        <button type="button" onclick="this.parentElement.remove()" style="margin-left:10px; color:red;">Töröl</button>
    `;
        container.appendChild(div);
        actorCount++;
    }
    // Legalább egy színész legyen
    addActorRow();
</script>

<?php
$content = ob_get_clean();
require '../Views/layout.php';
?>