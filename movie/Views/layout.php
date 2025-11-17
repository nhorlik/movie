<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mozifilmek</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>
    <header>
        <h1>Mozifilmek Adatbázis</h1>
        <nav>
            <a href="/">Főoldal</a> |
            <a href="/create">Új film</a> |
            <a href="/studios">Stúdiók</a> |
            <a href="/directors">Rendezők</a> |
            <a href="/categories">Kategóriák</a> |
            <a href="/actors">Színészek</a> |
            <a href="/ratings">Értékelések</a>
        </nav>
    </header>

    <main>
        <?= $content ?? '' ?>
    </main>

    <footer>
        <p>&copy; 2025 Mozifilmek</p>
    </footer>
</body>

</html>