<?php
include 'config.php';

$message = "";
$type_message = "";

// Récupérer les filières pour le formulaire
$query_filieres = "SELECT * FROM filieres";
$result_filieres = $connexion->query($query_filieres);

if(isset($_POST["valider"])){
    // Vérifier que les champs obligatoires ne sont pas vides
    if(!empty($_POST["nom"]) && !empty($_POST["prenoms"]) && !empty($_POST["email"])){
        $nom = $_POST["nom"];
        $prenoms = $_POST["prenoms"];
        $sexe = !empty($_POST["sexe"]) ? $_POST["sexe"] : NULL;
        $email = $_POST["email"];
        $contact = !empty($_POST["contact"]) ? $_POST["contact"] : NULL;
        $quartier = !empty($_POST["quartier"]) ? $_POST["quartier"] : NULL;
        $presentation = !empty($_POST["presentation"]) ? $_POST["presentation"] : NULL;
        $id_filiere = !empty($_POST["id_filiere"]) ? $_POST["id_filiere"] : NULL;
        
        // Vérifier que l'utilisateur n'existe pas déjà (par email)
        $query_check = "SELECT * FROM etudiants WHERE email = ?";
        $stmt_check = $connexion->prepare($query_check);
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        
        if($result_check->num_rows > 0){
            $message = "Cet étudiant existe déjà (email déjà utilisé) !";
            $type_message = "erreur";
        } else {
            // Insérer l'étudiant avec des prepared statements (prévention injection SQL)
            $query = "INSERT INTO etudiants (nom, prenoms, sexe, email, contact, quartier, presentation, id_filiere) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $connexion->prepare($query);
            $stmt->bind_param("sssssssi", $nom, $prenoms, $sexe, $email, $contact, $quartier, $presentation, $id_filiere);
            
            if($stmt->execute()){
                $message = "Étudiant ajouté avec succès !";
                $type_message = "succes";
                // Réinitialiser le formulaire
                $_POST = array();
            } else {
                $message = "Erreur lors de l'ajout de l'étudiant !";
                $type_message = "erreur";
            }
            $stmt->close();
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
    <title>Ajouter un Étudiant</title>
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
            <a href="liste_etudiant.php">[Consulter la liste des étudiants]</a>
        </div>
        
        <h1>AJOUTER UN ETUDIANT EN BD</h1>
        
        <?php if(!empty($message)): ?>
            <div class="message <?php echo $type_message; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" placeholder="Nom de l'étudiant" required>
            </div>
            
            <div class="form-group">
                <label for="prenoms">Prenoms</label>
                <input type="text" id="prenoms" name="prenoms" placeholder="Prenoms de l'étudiant" required>
            </div>
            
            <div class="form-group">
                <label for="sexe">Sexe</label>
                <select id="sexe" name="sexe">
                    <option value="">Choisir le genre</option>
                    <option value="M">Masculin</option>
                    <option value="F">Féminin</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Email de l'étudiant" required>
            </div>
            
            <div class="form-group">
                <label for="contact">Contact</label>
                <input type="text" id="contact" name="contact" placeholder="Contact de l'étudiant">
            </div>
            
            <div class="form-group">
                <label for="quartier">Quartier</label>
                <input type="text" id="quartier" name="quartier" placeholder="Quartier de l'étudiant">
            </div>
            
            <div class="form-group">
                <label for="id_filiere">Filière</label>
                <select id="id_filiere" name="id_filiere">
                    <option value="">Choisir la filière</option>
                    <?php 
                    if($result_filieres && $result_filieres->num_rows > 0){
                        while($filiere = $result_filieres->fetch_assoc()){
                            echo "<option value='".$filiere['id']."'>".$filiere['nom_filiere']."</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="presentation">Présentation</label>
                <textarea id="presentation" name="presentation" placeholder="Présentation de l'étudiant"></textarea>
            </div>
            
            <div class="button-group">
                <button type="submit" name="valider" class="btn-valider">Valider</button>
            </div>
        </form>
    </div>
</body>
</html>
