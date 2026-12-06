<?php
include("./../function/lib_escape.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Énigme 5</title>
  <!-- Les deux polices du site BIT//ARCADE -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Silkscreen:wght@400;700&display=swap">
  <link rel="stylesheet" href="./../assets/styles.css">
  <script src="./../function/lib.js"></script>
</head>
<body>

  <div class="enigme" id="5">
    <p class="numero">Bâtiment 5</p>
    <h1>La suite logique</h1>
    <p class="question">Quel est le prochain nombre ? 2, 3, 5, 7, 11, ?</p>

    <div class="champs">
      <input id="rep1" placeholder="réponse">
    </div>

    <div class="boutons">
      <button class="valider" onclick="valider('5')">Valider</button>
      <button class="passer" onclick="passer('5')">Passer</button>
    </div>

    <p id="message"></p>
  </div>

</body>
</html>
