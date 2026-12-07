// Script d'une page d'énigme (affichée dans l'iframe de la fenêtre modale).
// Quand l'énigme est terminée, on prévient la page parente (le plan)
// qui ferme la fenêtre et recharge l'affichage.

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
