// Script de la page du plan (map.php) :
//   1. dessine le contour du bâtiment survolé,
//   2. recharge le plan quand l'énigme affichée à droite est terminée.

const DELAI_RECHARGEMENT = 1000; // ms entre « énigme finie » et le rechargement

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

// ─── 2. Énigme finie ────────────────────────────────────────
// Les liens ont target="enigme" : le navigateur charge déjà la page dans
// l'iframe. Quand l'énigme est finie, elle prévient le plan, qui se recharge
// pour mettre à jour la progression (ou aller à la page de fin).
function ecouterEnigme() {
  const cadre = document.querySelector("iframe[name='enigme']");

  window.addEventListener("message", (e) => {
    if (e.origin !== window.location.origin || e.source !== cadre.contentWindow) return;
    if (e.data === "enigme-finie") {
      setTimeout(() => window.location.reload(), DELAI_RECHARGEMENT);
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  ecouterZones();
  ecouterEnigme();
});
