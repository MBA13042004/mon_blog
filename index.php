<?php
$bdd = new PDO('mysql:host=localhost;dbname=mon_blog;charset=utf8', 'root', '');
$billets = $bdd->query('SELECT * FROM T_BILLET ORDER BY BIL_ID DESC');

require 'vueAccueil.php';
