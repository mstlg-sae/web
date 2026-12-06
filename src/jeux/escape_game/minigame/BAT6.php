<?php
include("./../function/lib_escape.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Énigme 6</title>
  <!-- Les deux polices du site BIT//ARCADE -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Silkscreen:wght@400;700&display=swap">
  <link rel="stylesheet" href="./../assets/styles.css">
  <script src="./../function/lib.js"></script>
</head>
<body>

  <div class="enigme" id="6">
    <p class="numero">Bâtiment 6</p>
    <h1>L'amphithéâtre</h1>
    <p class="question">La première rangée possède 10 places, puis chaque rangée suivante en possède 2 de plus. Combien de places dans la 10e rangée ?</p>

    <div class="champs">
      <input id="rep1" placeholder="nombre de places">
    </div>

    <div class="boutons">
      <button class="valider" onclick="valider('6')">Valider</button>
      <button class="passer" onclick="passer('6')">Passer</button>
    </div>

    <p id="message"></p>
  </div>
</body>
</html>
