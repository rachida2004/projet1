<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>commander un maillot</title>
    <link rel="stylesheet" href="commander.css">
</head>
<body>
    
    <?php include("entete.php"); ?>
      <?php include("menu.php"); ?>
   
  <main class="container">
    <form id="commandeForm" action="traitement_commande.php" method="POST">
      <!-- Choix du maillot -->
      <div class="form-group">
        <label for="maillot">Choisissez votre maillot </label>
        <select id="maillot" name="maillot" required>
          <option value="">-- Sélectionnez un maillot --</option>
          <option value="psg" data-prix="9000">PSG - 9 000 FCFA</option>
          <option value="real" data-prix="8000">Real Madrid - 8 000 FCFA</option>
          <option value="barca" data-prix="9000">FC Barcelone - 9 000 FCFA</option>
           <option value="Burkina faso" data-prix="7000">Etalon Burkina - 7 000 FCFA</option>
        </select>
      </div>
 <!-- Taille -->
      <div class="form-group">
        <label for="taille">Taille </label>
        <select id="taille" name="taille" required>
          <option value="">-- Sélectionnez une taille --</option>
          <option value="S">S</option>
          <option value="M">M</option>
          <option value="L">L</option>
          <option value="XL">XL</option>
        </select>
      </div>

      <!-- Quantité -->
      <div class="form-group">
        <label for="quantite">Quantité </label>
        <input type="number" id="quantite" name="quantite" min="1" value="1" required>
      </div>

      <!-- Personnalisation -->
      <div class="form-group">
        <label for="nom">Nom </label>
        <input type="text" id="nom" name="nom" placeholder="Ex : MBAPPE">
      </div>

      <div class="form-group">
        <label for="numero">Numéro </label>
        <input type="number" id="numero" name="numero" placeholder="Ex : 7">
      </div>

      <!-- Total -->
      <div class="total">
        <strong>Total :</strong> <span id="total">0</span> FCFA
      </div>

      <!-- Bouton commander -->
      <div class="form-group">
        <button type="submit">Envoyer la commande</button>
      </div>
    </form>
  </main>
<script>
    // Calcul du total
    const maillotSelect = document.getElementById("maillot");
    const quantiteInput = document.getElementById("quantite");
    const totalSpan = document.getElementById("total");

    function calculerTotal() {
      const prix = maillotSelect.selectedOptions[0]?.getAttribute("data-prix") || 0;
      const quantite = quantiteInput.value || 1;
      totalSpan.textContent = prix * quantite;
    }

    maillotSelect.addEventListener("change", calculerTotal);
    quantiteInput.addEventListener("input", calculerTotal);
// Message de confirmation
    document.getElementById("commandeForm").addEventListener("submit", function(e) {
      e.preventDefault();
      alert("✅ Votre commande a bien été envoyée !");
      this.reset();
      totalSpan.textContent = "0";
    });
  </script>
<?php include("pied_de_page.php"); ?> 
</body>
</html>