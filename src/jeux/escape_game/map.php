
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Game · BIT//ARCADE</title>
    <!-- Le style commun du site BIT//ARCADE -->
    <link rel="stylesheet" href="./../../assets/style.css">
    <style>
        /* Le plan garde sa taille réelle, sinon les zones cliquables se décalent */
        .carte img { display: block; max-width: none; }

        .jeu { text-align: center; padding-block: 32px 48px; }
        .jeu h1 { font-size: 32px; margin: 0 0 8px; }
        .consigne { color: var(--muted); margin-bottom: 24px; }

        .carte { width: fit-content; max-width: 100%; margin: 0 auto; overflow-x: auto;
                 padding: 12px; background: #fff; border: 4px solid var(--accent); }

        .defi { margin-top: 32px; }
        .defi h2 { color: var(--accent); }
        .iframe_minigame { width: 100%; max-width: 560px; height: 440px; border: 0; }

        /* Chronomètre global */
        .chrono-global {
            margin: 20px auto 30px;
            padding: 15px;
            width: 220px;
            text-align: center;
            background: #1a1c24;
            border: 2px solid var(--accent);
            border-radius: 12px;
            color: var(--accent);
            font-size: 14px;
            font-weight: bold;
        }

        #temps-global {
            font-size: 32px;
            margin-top: 5px;
        }

        .chrono-global.urgent {
            color: #ff5a5f;
            border-color: #ff5a5f;
        }

        /* Le calque ne bloque pas la souris : les zones restent cliquables */
        .plan { position: relative; width: 873px; }
        #contour { position: absolute; top: 0; left: 0; pointer-events: none; }
        #contour * { fill: rgba(200, 245, 106, .35); stroke: #5c8a00; stroke-width: 3; }
    </style>
</head>
<body>
    <header>
        <div class="conteneur">
            <a class="logo" href="./../../index.php">
                <img src="./../../assets/logo.png" alt="Logo BIT//ARCADE">
                <span>BIT//ARCADE</span>
            </a>
            <nav>
                <a href="./../../index.php">Accueil</a>
                <a href="./../index.php" class="actif">Jeux</a>
            </nav>
        </div>
    </header>
    <main class="jeu">
    <div class="conteneur">
    <h1>Escape Game</h1>
    <p class="consigne">Clique sur un bâtiment du plan pour lancer son énigme.</p>
    <div class="carte">
        <map name="primary">
            <area shape="rect" coords="244,94,286,253" href="?minigame=1#minigame" alt="Aller à l'énigme du batiment 1 : Garros">
            <!--bat 2-->
            <area shape="poly" coords="232,253,359,253,359,387,282,387,282,292,232,292" href="?minigame=2#minigame" alt="Aller à l'énigme du batiment 2 : Boucher">
            <!--bat 3-->
            <area shape="rect" coords="360,92,724,285" href="?minigame=3#minigame" alt="Aller à l'énigme du batiment 3 : Bastie">
            <!--bat4-->
            <area shape="poly" coords="98,390,108,390,108,383,141,383,142,378,158,378,159,384,169,384,168,392,222,394,220,466,166,465,165,460,71,457" href="?minigame=4#minigame" alt="Aller à l'énigme du batiment 4 : ST EXUPERY">
            <!--bat5-->
            <area shape="poly" coords="480,332,622,336,621,376,634,377,634,382,672,383,670,431,532,426,533,385,549,385,549,380,480,378,480,372,451,371,451,365,480,365" href="?minigame=5#minigame" alt="Aller à l'énigme du batiment 5 : MERMOZ">
            <!--bat 6-->
            <area shape="circle" coords="420,435,58" href="?minigame=6#minigame" alt="Aller à l'énigme du batiment 6 : BLERIOT">
            <!--BAT 7-->
            <area shape="rect" coords="535,472,700,522" href="?minigame=7#minigame" alt="Aller à l'énigme du batiment 7 : Ancien loge du gardien">
            <!--bat 8-->
            <area shape="poly" coords="238,462,333,463,333,492,341,492,340,522,221,520,221,491,238,491" href="?minigame=8#minigame" alt="Aller à l'énigme du batiment 8 : Batiment modulaire (BDE)">

            
        </map>
        <div class="plan">
            <img src="./assets/map.png" usemap="#primary" alt="Plan de l'iut de velizy">
            <!-- Calque où l'on dessine le contour du bâtiment survolé -->
            <svg id="contour" width="873" height="553"></svg>
        </div>
    </div>
    <?php
    // Récupération de la minigame depuis les paramètres de l'URL
    if (isset($_GET['minigame'])) {
        $minigame = intval(htmlspecialchars($_GET["minigame"]));
        echo "<div class='defi' id='minigame'>";
        echo "<h2>Défi n°" .$minigame. "</h2>";
        // Ajoutez ici le contenu de votre minigame
        echo "<iframe src='./minigame/BAT".$minigame.".php' title='Enigme numéro ".$minigame."' class='iframe_minigame'></iframe>";
        echo "<div class='chrono-global'><p>TEMPS RESTANT</p><div id='temps-global'>04:00</div></div>";
        echo "</div>";
    }
    // injection bouton sucess
    ?>
    </div>
    </main>
    <script>
        const contour = document.getElementById("contour");

        // Dessine la forme d'une zone <area> à partir de ses coordonnées
        function dessiner(zone) {
            const c = zone.coords.split(",");
            if (zone.shape === "circle") {
                contour.innerHTML = `<circle cx="${c[0]}" cy="${c[1]}" r="${c[2]}"/>`;
            } else if (zone.shape === "rect") {
                contour.innerHTML = `<rect x="${c[0]}" y="${c[1]}" width="${c[2] - c[0]}" height="${c[3] - c[1]}"/>`;
            } else {
                contour.innerHTML = `<polygon points="${zone.coords}"/>`;
            }
        }

        for (const zone of document.querySelectorAll("area")) {
            zone.addEventListener("mouseover", () => dessiner(zone));
            zone.addEventListener("mouseout", () => contour.innerHTML = "");
            // Même effet quand on se déplace au clavier avec Tab
            zone.addEventListener("focus", () => dessiner(zone));
            zone.addEventListener("blur", () => contour.innerHTML = "");
        }

        // Chronomètre global de 4 minutes
        const DUREE = 240;
        const CLE_TIMER = "escape_game_fin";
        const parametres = new URLSearchParams(window.location.search);
        const affichage = document.getElementById("temps-global");
        const chrono = document.querySelector(".chrono-global");

        if (parametres.has("minigame") && affichage) {
            let dateFin = localStorage.getItem(CLE_TIMER);

            if (!dateFin) {
                dateFin = Date.now() + DUREE * 1000;
                localStorage.setItem(CLE_TIMER, dateFin);
            }

            function actualiserTimer() {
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
            }

            actualiserTimer();
            const intervalle = setInterval(actualiserTimer, 1000);
        }
    </script>
    <footer>
        <div class="conteneur">
            <span>BIT//ARCADE</span>
            <span class="page">Escape Game</span>
        </div>
    </footer>
</body>

</html>
