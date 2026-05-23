<?php
$fichier = 'colis.json';
$colis = json_decode(file_get_contents($fichier),true);
$recherche = "";
if (isset($_GET['recherche'])){
    $recherche = $_GET['recherche'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des colis</title>
</head>
<body>
    <h2>liste des colis</h2>
    <form action="GET">
        <input type="text" name="recherche" placeholder="Numero ou telephone">
        button type="submit">Rechercher</button>
    </form>
      </form>

    <br>

    <table border="1" cellpadding="10">

        <tr>
            <th>Numéro</th>
            <th>Client</th>
            <th>Téléphone</th>
            <th>Description</th>
            <th>Statut</th>
        </tr>
 <?php

        foreach ($colis as $c) {

            if (
                $recherche == "" ||
                strpos($c['numero'], $recherche) !== false ||
                strpos($c['telephone'], $recherche) !== false
            ) {

                echo "<tr>";
                echo "<td>".$c['numero']."</td>";
            

    </table>
    
</body>
</html>