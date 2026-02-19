<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon site</title>
  <style>
    /* ====== STYLE GÉNÉRAL ====== */
    body {
      margin: 0;
      font-family: 'Poppins', Arial, sans-serif;
    }

    /* ====== EN-TÊTE ====== */
    header {
      background-color: #333;
      color: white;
      display: flex;
      justify-content: space-between; /* logo à gauche, menu à droite */
      align-items: center;
      padding: 15px 40px;
      position: fixed; /* reste collé en haut */
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    /* ====== LOGO ====== */
    .logo {
      font-size: 1.5rem;
      font-weight: bold;
      letter-spacing: 1px;
    }

    /* ====== MENU ====== */
    nav {
      display: flex;
      gap: 30px; /* espace entre les liens */
    }

    nav a {
      color: white;
      text-decoration: none;
      font-size: 1rem;
      transition: color 0.3s;
    }

    nav a:hover {
      color: #ff9800; /* couleur au survol */
    }

    /* ====== CONTENU (pour test) ====== */
    main {
      padding-top: 100px; /* pour ne pas que le contenu soit caché sous le header */
      text-align: center;
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">MonLogo</div>
    <nav id="menu"> 
 <div class="element_menu">
 <h3>menu</h3>

<a href="accuiel.php">Accueil</a>
 <a href="a_propos.php">A PROPOS</a>
 <a href="contact.php">CONTACT</a>
 <a href="galerie.php">GALERIE</a>
<a href="commander.php">PASSAZ UNE COMMANDE</a>
 
 </nav>
  </header>

</body>
</html>