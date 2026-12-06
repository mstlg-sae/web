<?php
include("./../function/lib_escape.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Énigme 8</title>
  <!-- Les deux polices du site BIT//ARCADE -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Silkscreen:wght@400;700&display=swap">
  <link rel="stylesheet" href="./../assets/styles.css">
  <script src="./../function/lib.js"></script>
</head>
<body>

  <div class="enigme" id="8">
    <p class="numero">Bâtiment 8</p>
    <h1>L'équation mystère</h1>
    <p class="question">x² − x = 12. Trouve les deux solutions.</p>

    <div class="champs">
      <input id="rep1" placeholder="solution 1">
      <input id="rep2" placeholder="solution 2">
    </div>

    <div class="boutons">
      <button class="valider" onclick="valider('8')">Valider</button>
      <button class="passer" onclick="passer('8')">Passer</button>
    </div>

    <p id="message"></p>
  </div>

</body>
</html>
