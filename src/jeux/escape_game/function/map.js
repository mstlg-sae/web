// Script de la page du plan (map.php) :
//   1. dessine le contour du bâtiment survolé,
//   2. ouvre les énigmes dans une fenêtre modale (<dialog> + iframe).

const DELAI_FERMETURE = 1000; // ms entre « énigme résolue » et la fermeture de la fenêtre

// ─── 1. Contour du bâtiment survolé ─────────────────────────
function dessiner(contour, zone) {
  const c = zone.coords.split(",");
  if (zone.shape === "circle") {
    contour.innerHTML = `<circle cx="${c[0]}" cy="${c[1]}" r="${c[2]}"/>`;
  } else if (zone.shape === "rect") {
    contour.innerHTML = `<rect x="${c[0]}" y="${c[1]}" width="${c[2] - c[0]}" height="${c[3] - c[1]}"/>`;
  } else {
    contour.innerHTML = `<polygon points="${zone.coords}"/>`;
  }
}

function ecouterZones() {
  const contour = document.getElementById("contour");
  for (const zone of document.querySelectorAll("area")) {
    zone.addEventListener("mouseover", () => dessiner(contour, zone));
    zone.addEventListener("focus", () => dessiner(contour, zone));
    zone.addEventListener("mouseout", () => (contour.innerHTML = ""));
    zone.addEventListener("blur", () => (contour.innerHTML = ""));
  }
}

// ─── 2. Fenêtre modale des énigmes ──────────────────────────
function ecouterFenetre() {
  const fenetre = document.getElementById("fenetre-enigme");
  const cadre = fenetre.querySelector("iframe");

  // Les liens ont target="enigme" : le navigateur charge déjà la page dans
  // l'iframe, il ne reste qu'à afficher la fenêtre.
  for (const lien of document.querySelectorAll("[target='enigme']")) {
    lien.addEventListener("click", () => fenetre.showModal());
  }

  // Fermeture : bouton, touche Échap ou clic à l'extérieur
  fenetre.querySelector(".fermer").addEventListener("click", () => fenetre.close());
  fenetre.addEventListener("click", (e) => {
    if (e.target === fenetre) fenetre.close();
  });

  // Quelle que soit la façon de fermer, on recharge le plan : PHP arrête le
  // chrono et met à jour les scores, la liste des défis (ou redirige vers
  // la page de succès si la partie est terminée).
  fenetre.addEventListener("close", () => window.location.reload());

  // L'énigme prévient le plan quand elle est finie
  window.addEventListener("message", (e) => {
    if (e.origin !== window.location.origin || e.source !== cadre.contentWindow) return;
    if (e.data === "enigme-finie") {
      setTimeout(() => fenetre.close(), DELAI_FERMETURE);
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  ecouterZones();
  ecouterFenetre();
});
