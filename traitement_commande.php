<?php
/ --- CONFIGURATION DE LA BASE DE DONNÉES ---
$host = "localhost";
$user = "root";       // à changer si ton hébergeur a un autre identifiant
$pass = "";           // mot de passe de ton serveur MySQL
$dbname = "ms_store";

// Connexion à MySQL avec PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " .  $e->getMessage());

    // --- RÉCUPÉRATION DES COMMANDES ---
$stmt = $pdo->query("SELECT * FROM commandes ORDER BY date_commande DESC");
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Récupération des champs
    $maillot = $_POST['maillot'];
    $taille = $_POST['taille'];
    $quantite = (int)$_POST['quantite'];
    $nom = $_POST['nom'] ?? '';
    $numero = $_POST['numero'] ?? '';
    $client = $_POST['client'];
    $telephone = $_POST['telephone'];
    $adresse = $_POST['adresse'];
 // Prix du maillot selon le choix
    $prix_unit = 0;
    switch ($maillot) {
        case 'PSG': $prix_unit = 9000; break;
        case 'Real Madrid': $prix_unit = 8000; break;
        case 'FC Barcelone': $prix_unit = 9000; break;
    }

    $total = $prix_unit * $quantite;
     // --- ENREGISTREMENT DANS LA BASE DE DONNÉES ---
    $sql = "INSERT INTO commandes (client, telephone, adresse, maillot, taille, quantite, nom_perso, numero_perso, total)
            VALUES (:client, :telephone, :adresse, :maillot, :taille, :quantite, :nom, :numero, :total)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':client' => $client,
        ':telephone' => $telephone,
        ':adresse' => $adresse,
        ':maillot' => $maillot,
        ':taille' => $taille,
        ':quantite' => $quantite,
        ':nom' => $nom,
        ':numero' => $numero,
        ':total' => $total
    ]);


    echo "<!DOCTYPE html>
    <html lang='fr'>
    <head>
        <meta charset='UTF-8'>
        <title>Confirmation de commande</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f2f2f2;
                color: #333;
                text-align: center;
                margin-top: 50px;
            }
            .card {
                background: white;
                max-width: 500px;
                margin: auto;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            }
            h2 { color: #0d47a1; }
            p { line-height: 1.6; }
            .total { font-weight: bold; color: #e53935; }
               a {
                display: inline-block;
                margin-top: 20px;
                padding: 10px 20px;
                background: #0d47a1;
                color: white;
                text-decoration: none;
                border-radius: 8px;
            }
            a:hover { background: #1565c0; }
        </style>
    </head>
    <body>
        <div class='card'>
            <h2>Merci pour votre commande, $client !</h2>
             <p>Vous avez commandé <strong>$quantite</strong> maillot(s) de <strong>$maillot</strong> (taille <strong>$taille</strong>).</p>
            <p>Personnalisation : <strong>$nom $numero</strong></p>
            <p>Livraison à : <br><em>$adresse</em></p>
            <p>Téléphone : <strong>$telephone</strong></p>
            <p class='total'>Total à payer : $total FCFA</p>
            <a href='commande.html'>← Retour à la boutique</a>
        </div>
    </body>
    </html>";
}
else {
    header("Location: commande.html");
    exit;
}
?>


