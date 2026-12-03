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