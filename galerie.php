<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>MS-STORE - Galerie Maillots</title>
 <link rel="stylesheet" href="galerie.css">
<style>
    body { font-family: Arial; margin: 0; background: #f5f5f5; 
    background-color: aqua;}

    /* PAGE ACCUEIL */
    .clubs {
        display: flex; justify-content: center; gap: 30px;
        padding: 40px; flex-wrap: wrap;
    }
    .club {
        width: 220px; cursor: pointer; text-align: center;
        background: white; padding: 20px; border-radius: 12px;
        transition: 0.3s; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .club:hover { transform: scale(1.05); }
    .club img { width: 100%; border-radius: 10px; }

    /* PAGE CLUB */
    .club-page { display: none; padding: 20px; }
    .back-btn {
        margin-bottom: 20px; cursor: pointer;
        display: inline-block; padding: 8px 15px;
        background: #444; color: white; border-radius: 6px;
        
    }

    /* SLIDER */
    .slider {
        position: relative; max-width: 600px; margin: 0 auto;
        overflow: hidden; border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    .slides {
        display: flex; width: 100%;
        transition: transform 0.6s ease-in-out;
    }

    .slides img {
        width: 100%; cursor: pointer;
        transition: transform 0.4s ease, opacity 0.4s ease;
    }

    .slides img.animate {
        transform: scale(1.1);
        opacity: 0.8;
    }

    .prev, .next {
        position: absolute; top: 45%;
        padding: 10px 14px;
        background: rgba(0,0,0,0.55);
        color: white; font-size: 22px;
        border-radius: 50%; cursor: pointer;
        transition: 0.3s;
    }
    .prev:hover, .next:hover {
        background: rgba(0,0,0,0.8);
    }
    .prev { left: 10px; }
    .next { right: 10px; }

    /* ZOOM PLEIN ÉCRAN */
    #fullscreen {
        display: none; position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.9);
        justify-content: center; align-items: center;
    }

    #fullscreen img {
        width: 90%; max-width: 700px; border-radius: 10px;
        animation: zoomPop 0.4s ease;
    }

    @keyframes zoomPop {
        from { transform: scale(0.7); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
</style>
</head>
 <?php include("entete.php"); ?>
      <?php include("menu.php"); ?>
<body>

<!-- ACCUEIL -->
<div id="home">
    <h1 style="text-align:center;">MS-STORE – Galerie Maillots</h1>

    <div class="clubs">
        <div class="club" onclick="openClub('barca')">
            <img src="images/barca1.jpg"><h3>FC Barcelone</h3>
        </div>

        <div class="club" onclick="openClub('real')">
            <img src="images/real1.jpg"><h3>Real Madrid</h3>
        </div>

        <div class="club" onclick="openClub('psg')">
            <img src="images/psg1.jpg"><h3>PSG</h3>
        </div>

        <div class="club" onclick="openClub('bayern')">
            <img src="images/bayern1.jpg"><h3>Bayern Munich</h3>
        </div>
    </div>
</div>

<!-- PLEIN ÉCRAN -->
<div id="fullscreen" onclick="this.style.display='none'">
    <img id="zoomImg">
</div>

<!-- PAGE BARCA -->
<div id="barca" class="club-page">
    <div class="back-btn" onclick="goBack()">← Retour</div>
    <h2>FC Barcelone</h2>

    <div class="slider">
        <div class="slides" id="barcaSlides">
            <img src="images/barca1.jpg" onclick="zoom(this.src)">
            <img src="images/barca2.jpg" onclick="zoom(this.src)">
            <img src="images/barca3.jpg" onclick="zoom(this.src)">
             <img src="images/barca4.jpg" onclick="zoom(this.src)">
            <img src="images/barca5.jpg" onclick="zoom(this.src)">
            <img src="images/barca6.jpg" onclick="zoom(this.src)">
             <img src="images/barca7.jpg" onclick="zoom(this.src)">
            <img src="images/barca8.jpg" onclick="zoom(this.src)">
            <img src="images/barca9.jpg" onclick="zoom(this.src)">
            <img src="images/barca10.jpg" onclick="zoom(this.src)">
            <img src="images/barca11.jpg" onclick="zoom(this.src)">
            <img src="images/barca12.jpg" onclick="zoom(this.src)">
            <img src="images/barca13.jpg" onclick="zoom(this.src)">
            <img src="images/barca14.jpg" onclick="zoom(this.src)">

        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        </div>
        <div class="prev" onclick="prev('barcaSlides')">❮</div>
        <div class="next" onclick="next('barcaSlides')">❯</div>
    </div>
</div>

<!-- PAGE REAL -->
<div id="real" class="club-page">
    <div class="back-btn" onclick="goBack()">← Retour</div>
    <h2>Real Madrid</h2>

    <div class="slider">
        <div class="slides" id="realSlides">
            <img src="images/real1.jpg" onclick="zoom(this.src)">
            <img src="images/real2.jpg" onclick="zoom(this.src)">
            <img src="images/real3.jpg" onclick="zoom(this.src)">
             <img src="images/real4.jpg" onclick="zoom(this.src)">
            <img src="images/real5.jpg" onclick="zoom(this.src)">
            <img src="images/real6.jpg" onclick="zoom(this.src)">
             <img src="images/real7.jpg" onclick="zoom(this.src)">
            <img src="images/real8.jpg" onclick="zoom(this.src)">
            <img src="images/real9.jpg" onclick="zoom(this.src)">
             <img src="images/real10.jpg" onclick="zoom(this.src)">
            <img src="images/real11.jpg" onclick="zoom(this.src)">
            <img src="images/real12.jpg" onclick="zoom(this.src)">
        </div>
        </div>
        </div>
        </div>
        <div class="prev" onclick="prev('realSlides')">❮</div>
        <div class="next" onclick="next('realSlides')">❯</div>
    </div>
</div>

<!-- PAGE PSG -->
<div id="psg" class="club-page">
    <div class="back-btn" onclick="goBack()">← Retour</div>
    <h2>PSG</h2>

    <div class="slider">
        <div class="slides" id="psgSlides">
            <img src="images/psg1.jpg" onclick="zoom(this.src)">
            <img src="images/psg2.jpg" onclick="zoom(this.src)">
            <img src="images/psg3.jpg" onclick="zoom(this.src)">
        </div>
        <div class="prev" onclick="prev('psgSlides')">❮</div>
        <div class="next" onclick="next('psgSlides')">❯</div>
    </div>
</div>

<!-- PAGE BAYERN -->
<div id="bayern" class="club-page">
    <div class="back-btn" onclick="goBack()">← Retour</div>
    <h2>Bayern Munich</h2>

    <div class="slider">
        <div class="slides" id="bayernSlides">
            <img src="images/bayern1.jpg" onclick="zoom(this.src)">
            <img src="images/bayern2.jpg" onclick="zoom(this.src)">
            <img src="images/bayern3.jpg" onclick="zoom(this.src)">
        </div>
        <div class="prev" onclick="prev('bayernSlides')">❮</div>
        <div class="next" onclick="next('bayernSlides')">❯</div>
    </div>
</div>

<script>
function openClub(id) {
    document.getElementById("home").style.display = "none";
    document.getElementById(id).style.display = "block";
}

function goBack() {
    document.querySelectorAll(".club-page").forEach(p => p.style.display = "none");
    document.getElementById("home").style.display = "block";
}

function zoom(src) {
    document.getElementById("zoomImg").src = src;
    document.getElementById("fullscreen").style.display = "flex";
}

function next(slidesId) {
    const slides = document.getElementById(slidesId);
    const first = slides.firstElementChild;

    first.classList.add("animate");
    setTimeout(() => {
        first.classList.remove("animate");
        slides.appendChild(first);
    }, 400);
}

function prev(slidesId) {
    const slides = document.getElementById(slidesId);
    const last = slides.lastElementChild;

    last.classList.add("animate");
    setTimeout(() => {
        last.classList.remove("animate");
        slides.prepend(last);
    }, 400);
}
</script>

</body>
</html>
<?php include("pied_de_page.php"); ?> 