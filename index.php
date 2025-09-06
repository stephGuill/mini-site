<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="assets/css/common.css">
    
</head>
<body>
    <main>
    <?php
$pageTitle = "Accueil";
$pageStyle = "index.css";
include "includes/header.php";
?>

<section>
    <h2>Bienvenue sur notre mini-site PHP !</h2>
    <p>PHP (Hypertext Preprocessor) est un langage de programmation libre, principalement utilisé pour produire des pages Web dynamiques
via un serveur HTTP.</p>
    <p>Il est utilisé pour construire des sites interactifs, manipuler des bases de données, gérer des sessions, créer des formulaires, etc.</p>
</section>
</main>

<?php include "includes/footer.php"; ?>
</body>
</html>