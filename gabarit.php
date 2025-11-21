<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $titre ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div id="global">

<header id="id1">
    <a href="index.php"><h1 id="titreBlog">Mon Blog</h1></a>
    <p>Bienvenue sur ce modeste blog.</p>
</header>

<div id="contenu">
    <?= $contenu ?>
</div>

<footer id="piedBlog">
    <marquee>Blog réalisé avec PHP, HTML5 et CSS.</marquee>
</footer>

</div>

</body>
</html>
