document.addEventListener("DOMContentLoaded", () => {
  const enigme = document.querySelector(".enigme");

  if (enigme && enigme.dataset.fin === "1") {
    window.parent.postMessage("enigme-finie", window.location.origin);
  }

  const champ = document.querySelector(".champs input");
  if (champ) {
    champ.focus();
  }
});
