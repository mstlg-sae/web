<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Énigme 8</title>
  <!-- Les deux polices du site BIT//ARCADE -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Silkscreen:wght@400;700&display=swap">
  <style>
    /* Couleurs de la charte (web/src/assets/style.css) */
    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #0f1015;
      color: #e8e9ee;
      font-family: 'IBM Plex Mono', monospace;
    }

    /* La carte de l'énigme */
    .enigme {
      width: 90%;
      max-width: 460px;
      padding: 28px;
      background: #1a1c24;
      border: 1px solid #2b3142;
    }

    .numero {
      margin: 0;
      color: #c8f56a;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: .08em;
    }

    h1 {
      margin: 6px 0 20px;
      font-family: 'Silkscreen', monospace;
      font-size: 22px;
      text-transform: uppercase;
    }

    .question {
      margin: 0 0 20px;
      color: #9aa0ad;
      font-size: 16px;
      line-height: 1.6;
    }

    .champs {
      display: flex;
      gap: 10px;
    }

    input {
      flex: 1;
      min-width: 0;
      padding: 12px;
      background: #0f1015;
      color: #e8e9ee;
      border: 1px solid #2b3142;
      font: inherit;
      font-size: 18px;
    }

    input:focus {
      outline: none;
      border-color: #c8f56a;
    }

    .boutons {
      display: flex;
      gap: 10px;
      margin-top: 16px;
    }

    button {
      flex: 1;
      padding: 12px;
      font-family: 'Silkscreen', monospace;
      font-size: 13px;
      text-transform: uppercase;
      cursor: pointer;
      transition: opacity .15s, border-color .15s;
    }

    .valider {
      background: #c8f56a;
      color: #0f1015;
      border: 1px solid #c8f56a;
    }
    .valider:hover { opacity: .85; }

    .passer {
      background: transparent;
      color: #9aa0ad;
      border: 1px solid #2b3142;
    }
    .passer:hover { border-color: #9aa0ad; color: #e8e9ee; }

    #message {
      min-height: 1.5em;
      margin: 16px 0 0;
    }
    .rate   { color: #ff5a5f; }
    .bravo  { color: #c8f56a; }
  </style>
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
