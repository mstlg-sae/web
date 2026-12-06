function lire(id) {
  const texte = document.getElementById(id).value.replace("€", "").trim();
  return Number(texte.replace(",", "."));
}

// Affiche un message avec une couleur (classe CSS "rate" ou "bravo")
function afficher(texte, classe) {
  console.log("Afficher : "+texte+"| classe : "+classe)
  const message = document.getElementById("message");
  message.textContent = texte;
  message.className = classe;
}

function valider(batiment) {
  console.log("Valider : bat"+batiment );
  //TODO FInir le code proprement
  let reponse = Number(lire("rep1"));
  let etat = false;
  if (batiment==1){
    etat = (reponse==17);
  } else if (batiment==2) {
    etat = (reponse==200);
  } else if (batiment=3) {
    etat = (reponse==60);
  } else if (batiment=4) {
    etat = (reponse==1.2);
  } else if (batiment=5) {
    etat = (reponse==13);
  } else if (batiment=6) {
    etat = (reponse==28);
  } else if (batiment=7) {
    etat = (reponse==10);
  } else if (batiment=8) {
    let reponse2 = Number(lire("rep2"));
    etat = ((reponse == 4 && reponse2 == -3) || (reponse == -3 && reponse2 == 4));
  }
  console.log("etat : " +etat);
  if (etat){
    afficher("Bravo !", "bravo");
    terminer(batiment,"ok");
  } else {
    afficher("Raté, essaie encore.", "rate");
  }
  
}

function passer(batiment) {
  afficher("Énigme passée.", "rate");
  terminer(batiment,"skip");
}

function terminer(batiment,resultat) {
  
  // On retient le résultat : la carte le relira pour savoir où en est le joueur
  localStorage.setItem("escape_BAT"+batiment, resultat);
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
    // ─── 1. Survol des zones ──────────────────────────
    const contour = document.getElementById("contour");
    if (contour) {
        for (const zone of document.querySelectorAll("area")) {
            zone.addEventListener("mouseover", () => dessiner(zone));
            zone.addEventListener("mouseout", () => contour.innerHTML = "");
            zone.addEventListener("focus", () => dessiner(zone));
            zone.addEventListener("blur", () => contour.innerHTML = "");
        }
    }

    // ─── 2. Chronomètre global de 4 minutes ───────────
    const DUREE = 240;
    const CLE_TIMER = "escape_game_fin";
    const parametres = new URLSearchParams(window.location.search);
    const affichage = document.getElementById("temps-global");
    const chrono = document.querySelector(".chrono-global");

    if (!parametres.has("minigame") || !affichage) return;

    let dateFin = localStorage.getItem(CLE_TIMER);
    if (!dateFin) {
        dateFin = Date.now() + DUREE * 1000;
        localStorage.setItem(CLE_TIMER, dateFin);
    }

    const actualiserTimer = () => {
        const temps = Math.max(0, Math.ceil((Number(dateFin) - Date.now()) / 1000));
        const minutes = Math.floor(temps / 60);
        const secondes = temps % 60;

        affichage.textContent = String(minutes).padStart(2, "0") + ":" + String(secondes).padStart(2, "0");

        if (temps <= 30) {
            chrono.classList.add("urgent");
        }

        if (temps <= 0) {
            clearInterval(intervalle);
            localStorage.removeItem(CLE_TIMER);
            alert("Temps écoulé ! Vous avez perdu.");
            window.location.href = "map.php";
        }
    };

    actualiserTimer();
    const intervalle = setInterval(actualiserTimer, 1000);
}
