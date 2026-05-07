<?php
include 'config.php';

// Vérifier que l'ID est présent
if(!isset($_GET['id_etudiant']) || empty($_GET['id_etudiant'])){
    header("Location: liste_etudiant.php");
    exit();
}

$id_etudiant = $_GET['id_etudiant'];

// Récupérer les informations de l'étudiant
$query = "SELECT e.*, f.nom_filiere FROM etudiants e LEFT JOIN filieres f ON e.id_filiere = f.id WHERE e.id = ?";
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

$message = "";
$type_message = "";

// Traiter l'upload de photo
if(isset($_POST["upload_photo"])){
    if(!empty($_FILES["photo"]["name"])){
        $nom_fichier = $_FILES["photo"]["name"];
        $temp_fichier = $_FILES["photo"]["tmp_name"];
        $dossier_uploads = "uploads/";
        
        // Générer un nom de fichier unique
        $extension = pathinfo($nom_fichier, PATHINFO_EXTENSION);
        $nom_fichier_unique = "photo_" . $id_etudiant . "_" . time() . "." . $extension;
        $chemin_complet = $dossier_uploads . $nom_fichier_unique;
        
        // Vérifier que le fichier est une image
        $types_acceptes = ['jpg', 'jpeg', 'png', 'gif'];
        if(in_array(strtolower($extension), $types_acceptes)){
            if(move_uploaded_file($temp_fichier, $chemin_complet)){
                // Mettre à jour le nom du fichier en base de données
                $query_update = "UPDATE etudiants SET photo = ? WHERE id = ?";
                $stmt_update = $connexion->prepare($query_update);
                $stmt_update->bind_param("si", $nom_fichier_unique, $id_etudiant);
                
                if($stmt_update->execute()){
                    // Supprimer l'ancienne photo si elle existe
                    if(!empty($etudiant['photo']) && file_exists("uploads/" . $etudiant['photo'])){
                        unlink("uploads/" . $etudiant['photo']);
                    }
                    
                    $message = "Photo ajoutée avec succès !";
                    $type_message = "succes";
                    
                    // Recharger les données
                    $etudiant['photo'] = $nom_fichier_unique;
                } else {
                    $message = "Erreur lors de la mise à jour en base de données !";
                    $type_message = "erreur";
                    // Supprimer le fichier uploadé
                    unlink($chemin_complet);
                }
                $stmt_update->close();
            } else {
                $message = "Erreur lors de l'upload du fichier !";
                $type_message = "erreur";
            }
        } else {
            $message = "Format de fichier non accepté ! (jpg, jpeg, png, gif acceptés)";
            $type_message = "erreur";
        }
    } else {
        $message = "Veuillez sélectionner un fichier !";
        $type_message = "erreur";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Étudiant</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .top-link {
            margin-bottom: 20px;
        }
        
        .top-link a {
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }
        
        .top-link a:hover {
            text-decoration: underline;
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 24px;
        }
        
        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .photo-section {
            text-align: center;
        }
        
        .photo-section img {
            width: 100%;
            max-width: 300px;
            height: 300px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #ddd;
            margin-bottom: 20px;
        }
        
        .photo-placeholder {
            width: 100%;
            max-width: 300px;
            height: 300px;
            background-color: #e9ecef;
            border-radius: 8px;
            border: 2px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: #6c757d;
        }
        
        .upload-form {
            margin-top: 20px;
        }
        
        .upload-form input {
            display: block;
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 12px;
        }
        
        .upload-form button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .upload-form button:hover {
            background-color: #218838;
        }
        
        .info-section h2 {
            color: #333;
            font-size: 18px;
            margin-bottom: 20px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        
        .info-row {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 15px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .info-row label {
            font-weight: bold;
            color: #555;
        }
        
        .info-row span {
            color: #333;
            word-break: break-word;
        }
        
        .info-row span.empty {
            color: #999;
            font-style: italic;
        }
        
        .action-link {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }
        
        .action-link:hover {
            text-decoration: underline;
        }
        
        .message {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }
        
        .message.succes {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.erreur {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        @media (max-width: 768px) {
            .content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-link">
            <a href="liste_etudiant.php">[Consulter la liste des étudiants]</a>
        </div>
        
        <h1>INFORMATION ETUDIANT</h1>
        
        <?php if(!empty($message)): ?>
            <div class="message <?php echo $type_message; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="content">
            <div class="photo-section">
                <?php if(!empty($etudiant['photo']) && file_exists("uploads/" . $etudiant['photo'])): ?>
                    <img src="uploads/<?php echo htmlspecialchars($etudiant['photo']); ?>" alt="Photo de <?php echo htmlspecialchars($etudiant['prenoms']); ?>">
                <?php else: ?>
                    <div class="photo-placeholder">
                        Pas de photo
                    </div>
                <?php endif; ?>
                
                <div class="upload-form">
                    <form method="POST" enctype="multipart/form-data">
                        <label style="font-weight: bold; margin-bottom: 10px; display: block;">Enregistrement d'une image</label>
                        <input type="file" name="photo" accept="image/*" required>
                        <button type="submit" name="upload_photo">Valider</button>
                    </form>
                </div>
            </div>
            
            <div class="info-section">
                <h2>Informations</h2>
                
                <div class="info-row">
                    <label>Id</label>
                    <span><?php echo $etudiant['id']; ?></span>
                </div>
                
                <div class="info-row">
                    <label>Nom</label>
                    <span><?php echo htmlspecialchars($etudiant['nom']); ?></span>
                </div>
                
                <div class="info-row">
                    <label>Prenoms</label>
                    <span><?php echo htmlspecialchars($etudiant['prenoms']); ?></span>
                </div>
                
                <div class="info-row">
                    <label>Genre</label>
                    <span><?php echo $etudiant['sexe'] ? htmlspecialchars($etudiant['sexe']) : '-'; ?></span>
                </div>
                
                <div class="info-row">
                    <label>Email</label>
                    <span><?php echo htmlspecialchars($etudiant['email']); ?></span>
                </div>
                
                <div class="info-row">
                    <label>Quartier</label>
                    <span><?php echo $etudiant['quartier'] ? htmlspecialchars($etudiant['quartier']) : '-'; ?></span>
                </div>
                
                <div class="info-row">
                    <label>Contact</label>
                    <span><?php echo $etudiant['contact'] ? htmlspecialchars($etudiant['contact']) : '-'; ?></span>
                </div>
                
                <div class="info-row">
                    <label>Filière</label>
                    <span><?php echo $etudiant['nom_filiere'] ? htmlspecialchars($etudiant['nom_filiere']) : '-'; ?></span>
                </div>
                
                <a href="modifier_etudiant.php?id_etudiant=<?php echo $etudiant['id']; ?>" class="action-link">Modifier les informations d'étudiant</a>
            </div>
        </div>
    </div>
</body>
</html>
