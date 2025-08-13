<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../inclure/cours.css">
    <?php 
        include '../inclure/cours.php';
    ?>
    <title>Document</title>
</head>
<body>
    <h1>Exo pratique</h1>
    <form action="formulaire-valid.php" method="post">
        <div class="c100">
            <label for="prenom">Prenom : </label>
            <input type="text" name="prenom" id="prenom" required pattern="^[A-Za-z '-]+$" maxlength="2">
        </div>
        <div class="c100">
            <label for="mail">Email : </label>
            <input type="text" name="mail" id="mail" required pattern="^[A-Za-z]+@{1}[A-Za-z]+\.{1}[A-Za-z]{2,}$">
        </div>
        <div class="c100">
            <label for="age">Age : </label>
            <input type="text" name="age" id="age" min="12" max="99">
        </div>
        <div class="c100">
            <input type="radio" name="sexe" id="femme" value="femme">
            <label for="femme">Femme</label>
            <input type="radio" name="sexe" id="homme" value="homme">
            <label for="homme">Homme</label>
            <input type="radio" name="sexe" id="autre" value="autre">
            <label for="autre">Autre</label>
        </div>
        <div class="c100">
            <label for="pays">Pays de residence : </label>
            <select id="pays" name="pays">
                <optgroup label="Europe">
                    <option value="france">France</option>
                    <option value="belgique">Belgique</option>
                    <option value="pays-bas">Pays-bas</option>
                </optgroup>
                <optgroup label="Afrique">
                    <option value="algerie">Algerie</option>
                    <option value="cameroun">Cameroun</option>
                    <option value="rdcongo">RDCongo</option>
                    <option value="benin">Benin</option>
                    <option value="togo">Togo</option>
                </optgroup>
                <optgroup label="Amerique">
                    <option value="canada">Canada</option>
                    <option value="mexique">Mexique</option>
                    <option value="bresil">Bresil</option>
                </optgroup>
            </select>
        </div>
        <div class="c100" id="submit">
            <input type="submit" value="Envoyer">
        </div>
    </form>
</body>
</html>
