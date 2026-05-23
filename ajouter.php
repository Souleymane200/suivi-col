<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un colis</title>
</head>
<body>
    <h2>Ajouter un colis</h2>
     <form action="save.php" method="POST">

        <label>Numéro de suivi :</label><br>
        <input type="text" name="numero" required><br><br>

        <label>Nom du client :</label><br>
        <input type="text" name="client" required><br><br>

        <label>Téléphone :</label><br>
        <input type="text" name="telephone" required><br><br>

        <label>Description :</label><br>
        <textarea name="description" required></textarea><br><br>

        <label>Statut :</label><br>
        <select name="statut">
            <option>En attente</option>
            <option>En cours</option>
            <option>Livré</option>
        </select><br><br>

        <button type="submit">Ajouter</button>

    </form>

    <br>
    <a href="index.php">Voir les colis</a>

</body>
</html>