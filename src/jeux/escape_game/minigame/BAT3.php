
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Énigme 3</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Silkscreen:wght@400;700&display=swap">
  <style>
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
    .enigme {
      width: 90%;
      max-width: 460px;
      padding: 28px;
      background: #1a1c24;
      border: 1px solid #2b3142;
    }
    .numero { color: #c8f56a; font-size: 12px; }
    h1 { font-family: 'Silkscreen', monospace; font-size: 22px; }
    .question { color: #9aa0ad; line-height: 1.6; }
    input {
      width: 90%;
      padding: 12px;
      background: #0f1015;
      color: white;
      border: 1px solid #2b3142;
      font: inherit;
    }
    button {
      padding: 12px;
      margin-top: 16px;
      cursor: pointer;
      font-family: 'Silkscreen', monospace;
    }
    .valider { background: #c8f56a; border: 0; }
    .passer { background: transparent; color: white; border: 1px solid #2b3142; }
    #message { min-height: 1.5em; }
    .rate { color: #ff5a5f; }
    .bravo { color: #c8f56a; }
  </style>
</head>
<body>
<div class="enigme">
  <p class="numero">Bâtiment 3</p>
  <h1>L'imprimante</h1>
  <p class="question">
    L'imprimante démarre en 5 secondes puis imprime
    3 pages par seconde. Combien de pages imprime-t-elle
    en 25 secondes au total ?
  </p>

  <input id="rep1" type="number" placeholder="Nombre de pages">

  <br>
  <button class="valider" onclick="valider()">Valider</button>
  <button class="passer" onclick="passer()">Passer</button>

  <p id="message"></p>
</div>

<script>
function afficher(texte, classe) {
  const message = document.getElementById("message");
  message.textContent = texte;
  message.className = classe;
}

function valider() {
  const reponse = document.getElementById("rep1").value;

  if (reponse === "") {
    afficher("Entre une réponse.", "rate");
    return;
  }

  if (Number(reponse) === 60) {
    afficher("Bravo ! Impression terminée.", "bravo");
    terminer("ok");
  } else {
    afficher("Mauvaise réponse, réessaie.", "rate");
  }
}

function passer() {
  afficher("Énigme passée.", "");
  terminer("skip");
}

function terminer(resultat) {
  localStorage.setItem("escape_BAT3", resultat);
  window.parent.postMessage("enigme-finie", "*");
}
</script>
</body>
</html>
