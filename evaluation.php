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
$pageTitle = "Évaluation";
$pageStyle = "evaluation.css";
include "includes/header.php";
?>

<section>
    <h2>Auto-évaluation</h2>
    <table>
        <thead>
            <tr>
            <th>Module</th>
            <th>Note / 10</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Module 1</td><td>8</td></tr>
            <tr><td>Module 2</td><td>7</td></tr>
        </tbody>
    </table>
</section>
</main>
<?php include "includes/footer.php"; ?> 
</body>
</html>