<?php
include 'config.php';

// Récupérer tous les étudiants
$query = "SELECT e.*, f.nom_filiere FROM etudiants e LEFT JOIN filieres f ON e.id_filiere = f.id ORDER BY e.id DESC";
$result = $connexion->query($query);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Étudiants</title>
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
            max-width: 1200px;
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
            font-size: 28px;
        }
        
        .add-link {
            margin-bottom: 20px;
        }
        
        .add-link a {
            display: inline-block;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        
        .add-link a:hover {
            background-color: #218838;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        thead {
            background-color: #343a40;
            color: white;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #dee2e6;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #dee2e6;
        }
        
        tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .actions a, .actions button {
            padding: 6px 12px;
            font-size: 12px;
            text-decoration: none;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn-details {
            background-color: #17a2b8;
            color: white;
        }
        
        .btn-details:hover {
            background-color: #138496;
        }
        
        .btn-modifier {
            background-color: #007bff;
            color: white;
        }
        
        .btn-modifier:hover {
            background-color: #0056b3;
        }
        
        .btn-supprimer {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-supprimer:hover {
            background-color: #c82333;
        }
        
        .empty-message {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>LISTE DES ETUDIANTS</h1>
        
        <div class="add-link">
            <a href="ajout_etudiant.php">[Ajouter un étudiant]</a>
        </div>
        
        <?php if($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nom</th>
                        <th>Prenoms</th>
                        <th>Genre</th>
                        <th>Email</th>
                        <th>Quartier</th>
                        <th>Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $compteur = 1;
                    while($etudiant = $result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?php echo $compteur; ?></td>
                        <td><?php echo htmlspecialchars($etudiant['nom']); ?></td>
                        <td><?php echo htmlspecialchars($etudiant['prenoms']); ?></td>
                        <td><?php echo $etudiant['sexe'] ? htmlspecialchars($etudiant['sexe']) : '-'; ?></td>
                        <td><?php echo htmlspecialchars($etudiant['email']); ?></td>
                        <td><?php echo $etudiant['quartier'] ? htmlspecialchars($etudiant['quartier']) : '-'; ?></td>
                        <td><?php echo $etudiant['contact'] ? htmlspecialchars($etudiant['contact']) : '-'; ?></td>
                        <td>
                            <div class="actions">
                                <a href="details_etudiant.php?id_etudiant=<?php echo $etudiant['id']; ?>" class="btn-details">Voir plus</a>
                                <a href="modifier_etudiant.php?id_etudiant=<?php echo $etudiant['id']; ?>" class="btn-modifier">Modifier</a>
                                <a href="supprimer_etudiant.php?id_etudiant=<?php echo $etudiant['id']; ?>" class="btn-supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')">Supprimer</a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                    $compteur++;
                    endwhile; 
                    ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-message">
                Aucun étudiant enregistré pour le moment.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
