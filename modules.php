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
$pageTitle = "Modules";
$pageStyle = "modules.css";
include "includes/header.php";
?>

<section>
    <h2>Liste des modules</h2>

    <article>
        <h3>Module 1 :</h3>
        <ul>
            <li>Présentation de PHP</li>
            <li>Syntaxe de base</li>
            <li>Variables et types</li>
            <li>Conditions et boucles</li>
        </ul>
    </article>

    <article>
        <h3>Module 2 :</h3>
        <ul>
            <li>Fonctions</li>
            <li>Formulaires HTML</li>
            <li>Manipulation de chaînes</li>
        </ul>
    </article>

</section>
</main>

<?php include "includes/footer.php"; ?>
</body>
</html>