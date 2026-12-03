<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Énigme 4</title>
  <!-- Les deux polices du site BIT//ARCADE -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Silkscreen:wght@400;700&display=swap">
  <link rel="stylesheet" href="./../assets/styles.css">
</head>
<body>

  <div class="enigme">
    <p class="numero">Bâtiment 4</p>
    <h1>La réduction étudiante</h1>
    <p class="question">Un café coûte 1,50 € au BDE. Les adhérents ont 20 % de réduction. Combien paie un adhérent ?</p>

    <div class="champs">
      <input id="rep1" placeholder="prix en €">
    </div>

    <div class="boutons">
      <button class="valider" onclick="valider()">Valider</button>
      <button class="passer" onclick="passer()">Passer</button>
    </div>

    <p id="message"></p>
  </div>

<script>
// Transforme ce que le joueur tape en nombre ("1,20 €" -> 1.2)
function lire(id) {
  const texte = document.getElementById(id).value.replace("€", "").trim();
  return Number(texte.replace(",", "."));
}

// Affiche un message avec une couleur (classe CSS "rate" ou "bravo")
function afficher(texte, classe) {
  const message = document.getElementById("message");
  message.textContent = texte;
  message.className = classe;
}

function valider() {
  // La bonne réponse est 1,20 €
  if (lire("rep1") == 1.2) {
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
  localStorage.setItem("escape_BAT4", resultat);
  // On prévient la carte (la page qui contient l'iframe)
  window.parent.postMessage("enigme-finie", "*");
}
</script>
</body>
</html>
