<?php
// Connexion à la base de données
// PDO = PHP Data Objects (façon sécurisée de se connecter)

try {
    // Créer la connexion
    $pdo = new PDO('sqlite:database.db');
    // Activer les erreurs
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si ça échoue, afficher l'erreur
    die('Erreur de connexion: ' . $e->getMessage());
}
?>
