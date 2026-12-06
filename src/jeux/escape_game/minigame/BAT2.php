<?php
include("./../function/lib_escape.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Énigme 2</title>
  <!-- Les deux polices du site BIT//ARCADE -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Silkscreen:wght@400;700&display=swap">
  <link rel="stylesheet" href="./../assets/styles.css">
  <script src="./../function/lib.js"></script>
</head>
<body>

  <div class="enigme" id="2">
    <p class="numero">Bâtiment 2</p>
    <h1>Le digicode </h1>
    <p class="question">Le code est calculé ainsi : (2 puissance 3 fois 25). Quel est le code ?</p>

    <div class="champs">
      <input id="rep1" placeholder="prix en €">
    </div>

    <div class="boutons">
      <button class="valider" onclick="valider('2')">Valider</button>
      <button class="passer" onclick="passer('2')">Passer</button>
    </div>

    <p id="message"></p>
  </div>

<script>
// Transforme ce que le joueur tape en nombre ("1,20 €" -> 1.2)

</script>
</body>
</html>
