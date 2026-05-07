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

// Récupérer les filières
$query_filieres = "SELECT * FROM filieres";
$result_filieres = $connexion->query($query_filieres);

$message = "";
$type_message = "";

// Traiter la modification
if(isset($_POST["valider"])){
    if(!empty($_POST["nom"]) && !empty($_POST["prenoms"]) && !empty($_POST["email"])){
        $nom = $_POST["nom"];
        $prenoms = $_POST["prenoms"];
        $sexe = !empty($_POST["sexe"]) ? $_POST["sexe"] : NULL;
        $email = $_POST["email"];
        $contact = !empty($_POST["contact"]) ? $_POST["contact"] : NULL;
        $quartier = !empty($_POST["quartier"]) ? $_POST["quartier"] : NULL;
        $presentation = !empty($_POST["presentation"]) ? $_POST["presentation"] : NULL;
        $id_filiere = !empty($_POST["id_filiere"]) ? $_POST["id_filiere"] : NULL;
        
        // Vérifier que l'email n'existe pas pour un autre étudiant
        $query_check = "SELECT * FROM etudiants WHERE email = ? AND id != ?";
        $stmt_check = $connexion->prepare($query_check);
        $stmt_check->bind_param("si", $email, $id_etudiant);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        
        if($result_check->num_rows > 0){
            $message = "Cet email est déjà utilisé par un autre étudiant !";
            $type_message = "erreur";
        } else {
            // Mettre à jour l'étudiant
            $query_update = "UPDATE etudiants SET nom = ?, prenoms = ?, sexe = ?, email = ?, contact = ?, quartier = ?, presentation = ?, id_filiere = ?, updated_at = NOW() WHERE id = ?";
            $stmt_update = $connexion->prepare($query_update);
            $stmt_update->bind_param("sssssssii", $nom, $prenoms, $sexe, $email, $contact, $quartier, $presentation, $id_filiere, $id_etudiant);
            
            if($stmt_update->execute()){
                $message = "Étudiant modifié avec succès !";
                $type_message = "succes";
                
                // Recharger les données
                $etudiant['nom'] = $nom;
                $etudiant['prenoms'] = $prenoms;
                $etudiant['sexe'] = $sexe;
                $etudiant['email'] = $email;
                $etudiant['contact'] = $contact;
                $etudiant['quartier'] = $quartier;
                $etudiant['presentation'] = $presentation;
                $etudiant['id_filiere'] = $id_filiere;
            } else {
                $message = "Erreur lors de la modification !";
                $type_message = "erreur";
            }
            $stmt_update->close();
        }
        $stmt_check->close();
    } else {
        $message = "Veuillez remplir tous les champs obligatoires !";
        $type_message = "erreur";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Étudiant</title>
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
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .top-link {
            text-align: right;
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
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
        }
        
        input, textarea, select {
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
        
        input:focus, textarea:focus, select:focus {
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
        <div class="top-link">
            <a href="liste_etudiant.php">[Retour à la liste des étudiants]</a>
        </div>
        
        <h1>MODIFIER UN ETUDIANT</h1>
        
        <?php if(!empty($message)): ?>
            <div class="message <?php echo $type_message; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($etudiant['nom']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="prenoms">Prenoms</label>
                <input type="text" id="prenoms" name="prenoms" value="<?php echo htmlspecialchars($etudiant['prenoms']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="sexe">Sexe</label>
                <select id="sexe" name="sexe">
                    <option value="">Choisir le genre</option>
                    <option value="M" <?php echo ($etudiant['sexe'] == 'M') ? 'selected' : ''; ?>>Masculin</option>
                    <option value="F" <?php echo ($etudiant['sexe'] == 'F') ? 'selected' : ''; ?>>Féminin</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($etudiant['email']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="contact">Contact</label>
                <input type="text" id="contact" name="contact" value="<?php echo htmlspecialchars($etudiant['contact'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="quartier">Quartier</label>
                <input type="text" id="quartier" name="quartier" value="<?php echo htmlspecialchars($etudiant['quartier'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="id_filiere">Filière</label>
                <select id="id_filiere" name="id_filiere">
                    <option value="">Choisir la filière</option>
                    <?php 
                    if($result_filieres && $result_filieres->num_rows > 0){
                        while($filiere = $result_filieres->fetch_assoc()){
                            $selected = ($filiere['id'] == $etudiant['id_filiere']) ? 'selected' : '';
                            echo "<option value='".$filiere['id']."' $selected>".$filiere['nom_filiere']."</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="presentation">Présentation</label>
                <textarea id="presentation" name="presentation"><?php echo htmlspecialchars($etudiant['presentation'] ?? ''); ?></textarea>
            </div>
            
            <div class="button-group">
                <button type="submit" name="valider" class="btn-valider">Valider</button>
            </div>
        </form>
    </div>
</body>
</html>
