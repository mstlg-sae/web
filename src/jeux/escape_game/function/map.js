const DELAI_RECHARGEMENT = 1000;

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
