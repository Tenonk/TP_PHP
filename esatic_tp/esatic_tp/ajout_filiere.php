<?php
include 'config.php';

$message = "";
$type_message = "";

if(isset($_POST["valider"]) && !empty($_POST["nom_filiere"]) && !empty($_POST["description_filiere"])){
    $nom_filiere = $_POST["nom_filiere"];
    $description_filiere = $_POST["description_filiere"];
    
    // Vérifier que la filière n'existe pas déjà
    $query = "SELECT * FROM filieres WHERE nom_filiere = ?";
    $stmt = $connexion->prepare($query);
    $stmt->bind_param("s", $nom_filiere);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0){
        $message = "Cette filière existe déjà !";
        $type_message = "erreur";
    } else {
        // Insérer la nouvelle filière
        $query = "INSERT INTO filieres (nom_filiere, description_filiere) VALUES (?, ?)";
        $stmt = $connexion->prepare($query);
        $stmt->bind_param("ss", $nom_filiere, $description_filiere);
        
        if($stmt->execute()){
            $message = "Filière ajoutée avec succès !";
            $type_message = "succes";
            // Réinitialiser le formulaire
            $_POST = array();
        } else {
            $message = "Erreur lors de l'ajout de la filière !";
            $type_message = "erreur";
        }
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Filière</title>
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
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 24px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
        }
        
        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        input:focus, textarea:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        
        button {
            padding: 12px 30px;
            font-size: 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn-valider {
            background-color: #28a745;
            color: white;
        }
        
        .btn-valider:hover {
            background-color: #218838;
        }
        
        .btn-retour {
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            display: inline-block;
            padding: 12px 30px;
            border-radius: 4px;
        }
        
        .btn-retour:hover {
            background-color: #5a6268;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>AJOUTER UNE FILIERE EN BD</h1>
        
        <?php if(!empty($message)): ?>
            <div class="message <?php echo $type_message; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="nom_filiere">Nom de la filière</label>
                <input type="text" id="nom_filiere" name="nom_filiere" placeholder="Initulé de la filière" required>
            </div>
            
            <div class="form-group">
                <label for="description_filiere">Description de la filière</label>
                <textarea id="description_filiere" name="description_filiere" placeholder="Description de la filière" required></textarea>
            </div>
            
            <div class="button-group">
                <button type="submit" name="valider" class="btn-valider">Valider</button>
            </div>
        </form>
    </div>
</body>
</html>
