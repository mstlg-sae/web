<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Énigme 5</title>
  <!-- Les deux polices du site BIT//ARCADE -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Silkscreen:wght@400;700&display=swap">
  <link rel="stylesheet" href="./../assets/styles.css">
</head>
<body>

  <div class="enigme">
    <p class="numero">Bâtiment 5</p>
    <h1>La suite logique</h1>
    <p class="question">Quel est le prochain nombre ? 2, 3, 5, 7, 11, ?</p>

    <div class="champs">
      <input id="rep1" placeholder="réponse">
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
  // La bonne réponse est 13
  if (lire("rep1") == 13) {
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
  localStorage.setItem("escape_BAT5", resultat);
  // On prévient la carte (la page qui contient l'iframe)
  window.parent.postMessage("enigme-finie", "*");
}
</script>
</body>
</html>
