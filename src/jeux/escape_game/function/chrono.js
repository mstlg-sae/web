// Affichage du chrono global.
// Le calcul du temps est fait par PHP : ce script ne fait qu'afficher
// le nombre de secondes donné dans l'attribut data-restant.
//   data-restant : secondes restantes au moment du chargement de la page
//   data-actif="1" : le décompte tourne (une énigme est ouverte)

const SEUIL_URGENCE = 30; // le chrono devient rouge sous 30 secondes

// 125 secondes -> "02:05"
function formaterTemps(secondes) {
  const minutes = Math.floor(secondes / 60);
  const reste = secondes % 60;
  return String(minutes).padStart(2, "0") + ":" + String(reste).padStart(2, "0");
}

function demarrerChrono(chrono) {
  const affichage = chrono.querySelector(".chrono-temps");
  const fin = Date.now() + Number(chrono.dataset.restant) * 1000;

  function actualiser() {
    const restant = Math.max(0, Math.ceil((fin - Date.now()) / 1000));
    affichage.textContent = formaterTemps(restant);
    chrono.classList.toggle("urgent", restant < SEUIL_URGENCE);

    if (restant === 0 && chrono.dataset.actif === "1") {
      // Temps écoulé : on recharge la page, PHP termine alors la partie
      window.location.assign(window.location.href);
    }
  }

  actualiser();
  if (chrono.dataset.actif === "1") {
    setInterval(actualiser, 250);
  }
}

document.addEventListener("DOMContentLoaded", () => {
  for (const chrono of document.querySelectorAll(".chrono[data-restant]")) {
    demarrerChrono(chrono);
  }
});
