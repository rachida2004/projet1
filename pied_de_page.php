<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pied de page</title>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', Arial, sans-serif;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    main {
      flex: 1; /* pousse le footer en bas si peu de contenu */
      text-align: center;
      padding: 50px 20px;
    }

    /* ====== PIED DE PAGE ====== */
    footer {
      background-color: #333;
      color: black;
      padding: 30px 20px;
      text-align: center;
    }

    .footer-content {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 15px;
    }

    .footer-links a {
      color: white;
      text-decoration: none;
      margin: 0 10px;
      transition: color 0.3s;
    }

    .footer-links a:hover {
      color: #ff9800;
    }

    .social-icons a {
      color: white;
      margin: 0 8px;
      font-size: 20px;
      text-decoration: none;
    }

    .social-icons a:hover {
      color: #ff9800;
    }

    .footer-bottom {
      border-top: 1px solid #555;
      margin-top: 20px;
      padding-top: 10px;
      font-size: 0.9rem;
      color: #aaa;
    }
  </style>
</head>
<body>
  <footer>
  <div class="footer-content">

    <!-- Liens internes -->
    <div class="footer-links">
      <a href="accueil.php">Accueil</a>
      <a href="galerie.php">Galerie</a>
      <a href="contact.php">Contact</a>
      <a href="commander.php">Passez une commande</a>
    </div>

    <!-- Réseaux sociaux -->
    <div class="social-icons">
      🌐 <a href="https://facebook.com/profile.php?id=615584199991356" target="_blank">Facebook</a> |
      📸 <a href="https://instagram.com/rach.i4867" target="_blank">Instagram</a> |
      📞 <a href="https://wa.me/22606031093" target="_blank">WhatsApp</a>
    </div>

    <div class="footer-bottom">
      &copy; 2025 MS-STORE. Tous droits réservés.
    </div>

  </div>
</footer>

      </div>

      
    </div>
  </footer>

</body>
</html>