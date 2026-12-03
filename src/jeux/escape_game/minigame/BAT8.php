<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Énigme 8</title>
  <!-- Les deux polices du site BIT//ARCADE -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Silkscreen:wght@400;700&display=swap">
  <link rel="stylesheet" href="./../assets/styles.css">
</head>
<body>

  <div class="enigme">
    <p class="numero">Bâtiment 8</p>
    <h1>L'équation mystère</h1>
    <p class="question">x² − x = 12. Trouve les deux solutions.</p>

    <div class="champs">
      <input id="rep1" placeholder="solution 1">
      <input id="rep2" placeholder="solution 2">
    </div>

    <div class="boutons">
      <button class="valider" onclick="valider()">Valider</button>
      <button class="passer" onclick="passer()">Passer</button>
    </div>

    <p id="message"></p>
  </div>

<script>
// Transforme ce que le joueur tape en nombre ("1,20" -> 1.2)
function lire(id) {
  return Number(document.getElementById(id).value.replace(",", "."));
}

// Affiche un message avec une couleur (classe CSS "rate" ou "bravo")
function afficher(texte, classe) {
  const message = document.getElementById("message");
  message.textContent = texte;
  message.className = classe;
}

function valider() {
  const a = lire("rep1");
  const b = lire("rep2");

  // Les deux ordres sont acceptés : 4 et -3, ou -3 et 4
  if ((a == 4 && b == -3) || (a == -3 && b == 4)) {
    afficher("Bravo !", "bravo");
    terminer("ok");
  } else {
    afficher("Raté, essaie encore.", "rate");
  }
}

function passer() {
  afficher("Énigme passée.", "");
  terminer("skip");
}

function terminer(resultat) {
  // On retient le résultat : la carte le relira pour savoir où en est le joueur
  localStorage.setItem("escape_BAT8", resultat);
  // On prévient la carte (la page qui contient l'iframe)
  window.parent.postMessage("enigme-finie", "*");
}
</script>
</body>
</html>
