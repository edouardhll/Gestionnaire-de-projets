<?php
require_once("./models/Bdd.php");

$pdo = Bdd::getConnection();
$pdo2 = Bdd::getConnection();

var_dump($pdo === $pdo2);   // doit afficher true