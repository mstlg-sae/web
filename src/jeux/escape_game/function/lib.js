// ─── Constantes ─────────────────────────────
const DUREE_GLOBALE    = 240;   // 4 minutes
const LIMITE_PAR_ENIGME = 30;   // 30 s par énigme (avertissement rouge)
const NB_ENIGMES       = 8;
const CLE_CONSOMME     = "escape_game_temps_consomme";
const CLE_DEBUT        = "escape_game_debut";

function lire(id) {
  const texte = document.getElementById(id).value.replace("€", "").trim();
  return Number(texte.replace(",", "."));
}

function afficher(texte, classe) {
  const message = document.getElementById("message");
  message.textContent = texte;
  message.className = classe;
}

function valider(batiment) {
  batiment = Number(batiment);
  const reponse = Number(lire("rep1"));
  let etat = false;

  if (batiment === 1) {
    etat = (reponse === 17);
  } else if (batiment === 2) {
    etat = (reponse === 200);
  } else if (batiment === 3) {
    etat = (reponse === 60);
  } else if (batiment === 4) {
    etat = (reponse === 1.2);
  } else if (batiment === 5) {
    etat = (reponse === 13);
  } else if (batiment === 6) {
    etat = (reponse === 28);
  } else if (batiment === 7) {
    etat = (reponse === 10);
  } else if (batiment === 8) {
    const reponse2 = Number(lire("rep2"));
    etat = ((reponse === 4 && reponse2 === -3) || (reponse === -3 && reponse2 === 4));
  }

  if (etat) {
    afficher("Bravo !", "bravo");
    terminer(batiment, "ok");
  } else {
    afficher("Raté, essaie encore.", "rate");
  }
}

function passer(batiment) {
  afficher("Énigme passée.", "rate");
  terminer(batiment, "skip");
}

function terminer(batiment, resultat) {
  localStorage.setItem("escape_BAT" + batiment, resultat);
  window.parent.postMessage("enigme-finie", "*");
}

function dessiner(zone) {
  const contour = document.getElementById("contour");
  if (!contour) return;
  const c = zone.coords.split(",");
  if (zone.shape === "circle") {
    contour.innerHTML = `<circle cx="${c[0]}" cy="${c[1]}" r="${c[2]}"/>`;
  } else if (zone.shape === "rect") {
    contour.innerHTML = `<rect x="${c[0]}" y="${c[1]}" width="${c[2] - c[0]}" height="${c[3] - c[1]}"/>`;
  } else {
    contour.innerHTML = `<polygon points="${zone.coords}"/>`;
  }
}

function area_listen() {
  // ─── 1. Survol des zones ─────────────────
  const contour = document.getElementById("contour");
  if (contour) {
    for (const zone of document.querySelectorAll("area")) {
      zone.addEventListener("mouseover", () => dessiner(zone));
      zone.addEventListener("mouseout", () => contour.innerHTML = "");
      zone.addEventListener("focus", () => dessiner(zone));
      zone.addEventListener("blur", () => contour.innerHTML = "");
    }
  }
  remplirTableau();
  // ─── 2. Chronomètre global ───────────────
  const parametres = new URLSearchParams(window.location.search);
  const affichage = document.getElementById("temps-global");
  const chrono    = document.querySelector(".chrono-global");

  // Chrono actif uniquement quand une énigme est ouverte
  if (!parametres.has("minigame") || !affichage) return;

  let tempsConsomme = Number(localStorage.getItem(CLE_CONSOMME)) || 0;
  let debut         = Number(localStorage.getItem(CLE_DEBUT))    || 0;

  // Si pas de début valide (première énigme, ou état resté d'un crash),
  // on repart de maintenant
  if (debut === 0 || Date.now() - debut > 5000) {
    debut = Date.now();
    localStorage.setItem(CLE_DEBUT, debut);
  }

  let intervalle = null;
  let termine    = false;

  // ─── Pause : on capitalise le temps de l'énigme courante ───
  const pauseTimer = () => {
    if (intervalle === null) return;
    clearInterval(intervalle);
    intervalle = null;
    tempsConsomme += (Date.now() - debut) / 1000;
    localStorage.setItem(CLE_CONSOMME, tempsConsomme);
    localStorage.removeItem(CLE_DEBUT);
  };

  // ─── Tick : mise à jour de l'affichage ───
  const actualiserTimer = () => {
    const ecouleCourant = (Date.now() - debut) / 1000;
    const restant       = DUREE_GLOBALE - tempsConsomme - ecouleCourant;
    const temps         = Math.max(0, Math.ceil(restant));
    const minutes       = Math.floor(temps / 60);
    const secondes      = temps % 60;

    affichage.textContent =
      String(minutes).padStart(2, "0") + ":" + String(secondes).padStart(2, "0");

    // Rouge : 30s écoulés sur l'énigme courante OU moins de 30s restantes
    if (ecouleCourant >= LIMITE_PAR_ENIGME || restant <= LIMITE_PAR_ENIGME) {
      chrono.classList.add("urgent");
    }

    // Temps écoulé : on passe toutes les énigmes non résolues
    if (restant <= 0 && !termine) {
      termine = true;
      if (intervalle !== null) {
        clearInterval(intervalle);
        intervalle = null;
      }
      for (let i = 1; i <= NB_ENIGMES; i++) {
        if (!localStorage.getItem("escape_BAT" + i)) {
          localStorage.setItem("escape_BAT" + i, "skip");
        }
      }
      localStorage.removeItem(CLE_CONSOMME);
      localStorage.removeItem(CLE_DEBUT);
      alert("Temps écoulé ! Toutes les énigmes non résolues sont passées.");
      window.location.href = "map.php";
    }
  };

  // Lancement
  intervalle = setInterval(actualiserTimer, 1000);
  actualiserTimer();

  // ─── Pause sur message (valider / passer depuis l'iframe) ───
  window.addEventListener("message", (e) => {
    if (e.data === "enigme-finie") pauseTimer();
  });

  // ─── Pause sur fermeture / navigation ───
  window.addEventListener("beforeunload", pauseTimer);
  window.addEventListener("pagehide", pauseTimer);
}
// ─── Tableau de statut des énigmes ───
const NOMS_ENIGMES = {
    1: "Garros",
    2: "Boucher",
    3: "Bastie",
    4: "ST EXUPERY",
    5: "MERMOZ",
    6: "BLERIOT",
    7: "Ancien loge du gardien",
    8: "Batiment modulaire (BDE)"
};

function remplirTableau() {
    const tbody = document.querySelector("#tableau-enigmes tbody");
    if (!tbody) return;
    tbody.innerHTML = "";
    for (let i = 1; i <= NB_ENIGMES; i++) {
        const etat = localStorage.getItem("escape_BAT" + i);
        const symbole = (etat === "ok") ? "✅" : "❌";
        const tr = document.createElement("tr");
        const td1 = document.createElement("td");
        td1.textContent = `Énigme du bâtiment ${i} : ${NOMS_ENIGMES[i]}`;
        const td2 = document.createElement("td");
        td2.textContent = symbole;
        tr.appendChild(td1);
        tr.appendChild(td2);
        tbody.appendChild(tr);
    }
}