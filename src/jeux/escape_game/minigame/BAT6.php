<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Énigme 6</title>
  <!-- Les deux polices du site BIT//ARCADE -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Silkscreen:wght@400;700&display=swap">
  <link rel="stylesheet" href="./../assets/styles.css">
</head>
<body>

  <div class="enigme">
    <p class="numero">Bâtiment 6</p>
    <h1>L'amphithéâtre</h1>
    <p class="question">La première rangée possède 10 places, puis chaque rangée suivante en possède 2 de plus. Combien de places dans la 10e rangée ?</p>

    <div class="champs">
      <input id="rep1" placeholder="nombre de places">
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
  // La bonne réponse est 28
  if (lire("rep1") == 28) {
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
  localStorage.setItem("escape_BAT6", resultat);
  // On prévient la carte (la page qui contient l'iframe)
  window.parent.postMessage("enigme-finie", "*");
}
</script>
</body>
</html>
