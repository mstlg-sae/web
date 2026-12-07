// Script d'une page d'énigme (affichée dans l'iframe à côté du plan).
// Quand l'énigme est terminée, on prévient la page parente (le plan)
// qui se recharge pour mettre à jour la progression.

document.addEventListener("DOMContentLoaded", () => {
  const enigme = document.querySelector(".enigme");

  // data-fin="1" est écrit par PHP quand l'énigme vient d'être résolue
  // ou que la partie est terminée
  if (enigme && enigme.dataset.fin === "1") {
    window.parent.postMessage("enigme-finie", window.location.origin);
  }

  // Curseur directement dans le champ de réponse
  const champ = document.querySelector(".champs input");
  if (champ) {
    champ.focus();
  }
});
