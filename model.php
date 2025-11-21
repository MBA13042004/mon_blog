<?php
function getBdd() {
    return new PDO(
        'mysql:host=localhost;dbname=mon_blog;charset=utf8',
        'root',
        '',
        array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
    );
}

function getBillets() {
    $bdd = getBdd();
    return $bdd->query(
        'SELECT BIL_ID AS id, BIL_DATE AS date, BIL_TITRE AS titre, BIL_CONTENU AS contenu
         FROM T_BILLET
         ORDER BY BIL_ID DESC'
    );
}
