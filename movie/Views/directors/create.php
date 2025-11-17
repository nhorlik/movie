<?php ob_start(); ?>
<h2>Új rendező</h2>
<form method="POST" action="/director_store">
    <label>Keresztnév: <input type="text" name="first_name" required></label><br><br>
    <label>Vezetéknév: <input type="text" name="last_name" required></label><br><br>
    <label>Születési dátum: <input type="date" name="birth_date"></label><br><br>
    <label>Nemzetiség: <input type="text" name="nationality"></label><br><br>
    <button type="submit">Mentés</button>
</form>
<?php
$content = ob_get_clean();
require '../Views/layout.php';
?>