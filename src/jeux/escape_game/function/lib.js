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

function valider(batiment,reponse) {

  //TODO FInir le code proprement
  if (batiment==4){
  // La bonne réponse est 1,20 €
    if (lire("rep1") == 1.2) {
      afficher("Bravo !", "bravo");
      terminer("ok");
    } else {
      afficher("Raté, essaie encore.", "rate");
  }
  }
  
}

function passer() {
  afficher("Énigme passée.", "");
  terminer("skip");
}

function terminer(batiment,resultat) {
  
  // On retient le résultat : la carte le relira pour savoir où en est le joueur
  localStorage.setItem("escape_BAT4", resultat);
  // On prévient la carte (la page qui contient l'iframe)
  window.parent.postMessage("enigme-finie", "*");

}

// Dessine la forme d'une zone <area> à partir de ses coordonnées
function dessiner(zone) {
    const contour = document.getElementById("contour");
    const c = zone.coords.split(",");
    if (zone.shape === "circle") {
        contour.innerHTML = `<circle cx="${c[0]}" cy="${c[1]}" r="${c[2]}"/>`;
    } else if (zone.shape === "rect") {
        contour.innerHTML = `<rect x="${c[0]}" y="${c[1]}" width="${c[2] - c[0]}" height="${c[3] - c[1]}"/>`;
    } else {
        contour.innerHTML = `<polygon points="${zone.coords}"/>`;
    }
}
function area_listen(){
    const contour = document.getElementById("contour");
    for (const zone of document.querySelectorAll("area")) {
        zone.addEventListener("mouseover", () => dessiner(zone));
        zone.addEventListener("mouseout", () => contour.innerHTML = "");
        // Même effet quand on se déplace au clavier avec Tab
        zone.addEventListener("focus", () => dessiner(zone));
        zone.addEventListener("blur", () => contour.innerHTML = "");
    }
}
