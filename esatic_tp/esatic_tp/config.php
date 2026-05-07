<?php
// Configuration de la base de données
$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$base_donnees = "esatic_tp_twin_2";

// Connexion à la base de données
$connexion = new mysqli($serveur, $utilisateur, $motdepasse, $base_donnees);

// Vérifier la connexion
if ($connexion->connect_error) {
    die("Erreur de connexion : " . $connexion->connect_error);
}

// Définir le charset
$connexion->set_charset("utf8");
?>
