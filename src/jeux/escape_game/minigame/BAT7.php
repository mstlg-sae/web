<?php
include("./../function/lib_escape.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Énigme 7</title>
  <!-- Les deux polices du site BIT//ARCADE -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Silkscreen:wght@400;700&display=swap">
  <link rel="stylesheet" href="./../assets/styles.css">
  <script src="./../function/lib.js"></script>
</head>
<body>

  <div class="enigme" id="7">
    <p class="numero">Bâtiment 7</p>
    <h1>Le défi informatique</h1>
    <p class="question">Convertis le nombre binaire 1010 en nombre décimal.</p>

    <div class="champs">
      <input id="rep1" placeholder="en décimal">
    </div>

    <div class="boutons">
      <button class="valider" onclick="valider('7')">Valider</button>
      <button class="passer" onclick="passer('7')">Passer</button>
    </div>

    <p id="message"></p>
  </div>

</body>
</html>
