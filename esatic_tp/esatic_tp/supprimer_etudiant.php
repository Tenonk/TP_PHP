<?php
include 'config.php';

// Vérifier que l'ID est présent
if(!isset($_GET['id_etudiant']) || empty($_GET['id_etudiant'])){
    header("Location: liste_etudiant.php");
    exit();
}

$id_etudiant = $_GET['id_etudiant'];

// Récupérer les informations de l'étudiant
$query = "SELECT * FROM etudiants WHERE id = ?";
$stmt = $connexion->prepare($query);
$stmt->bind_param("i", $id_etudiant);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: liste_etudiant.php");
    exit();
}

$etudiant = $result->fetch_assoc();
$stmt->close();

// Supprimer l'étudiant
$query_delete = "DELETE FROM etudiants WHERE id = ?";
$stmt_delete = $connexion->prepare($query_delete);
$stmt_delete->bind_param("i", $id_etudiant);
$stmt_delete->execute();

// Supprimer la photo si elle existe
if(!empty($etudiant['photo']) && file_exists("uploads/" . $etudiant['photo'])){
    unlink("uploads/" . $etudiant['photo']);
}

$stmt_delete->close();

// Rediriger vers la liste des étudiants
header("Location: liste_etudiant.php");
exit();
?>
