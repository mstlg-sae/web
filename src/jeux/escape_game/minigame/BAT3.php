<?php
include("./../function/lib_escape.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Énigme 3</title>
  <!-- Les deux polices du site BIT//ARCADE -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Silkscreen:wght@400;700&display=swap">
  <link rel="stylesheet" href="./../assets/styles.css">
  <script src="./../function/lib.js"></script>
</head>
<body>

  <div class="enigme" id="3">
    <p class="numero">Bâtiment 3</p>
    <h1>L'imprimante</h1>
    <p class="question">Elle démarre en 5 secondes puis imprime 3 pages/seconde. Combien de pages imprime-t-elle en 25 secondes au total ? </p>

    <div class="champs">
      <input id="rep1" placeholder="prix en €">
    </div>

    <div class="boutons">
      <button class="valider" onclick="valider('3')">Valider</button>
      <button class="passer" onclick="passer('3')">Passer</button>
    </div>

    <p id="message"></p>
  </div>

<script>
// Transforme ce que le joueur tape en nombre ("1,20 €" -> 1.2)

</script>
</body>
</html>
