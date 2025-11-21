<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Blog</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div id="global">

<header id="id1">
    <a href="index.php"><h1 id="titreBlog">Mon Blog</h1></a>
    <p>Bienvenue sur ce modeste blog.</p>
</header>

<div id="contenu">
<?php foreach ($billets as $billet): ?>
    <article>
        <header>
            <h1 class="titreBillet"><?= htmlspecialchars($billet['BIL_TITRE']) ?></h1>
            <time><?= $billet['BIL_DATE'] ?></time>
        </header>
        <p><?= nl2br(htmlspecialchars($billet['BIL_CONTENU'])) ?></p>
    </article>
    <hr>
<?php endforeach; ?>
</div>

<footer id="piedBlog">
    <marquee>Blog réalisé avec PHP, HTML5 et CSS.</marquee>
</footer>

</div>
</body>
</html>
