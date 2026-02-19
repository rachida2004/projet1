<?php
// Connexion à la base de données
$host = "localhost";
$db   = "ms_store_contact";
$user = "root";      // ton utilisateur MySQL
$pass = "";          // ton mot de passe MySQL
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Vérification POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Nettoyage des données
    function nettoyer($data) {
        return htmlspecialchars(trim($data));
    }

    $nom       = nettoyer($_POST['nom'] ?? '');
    $prenom    = nettoyer($_POST['prenom'] ?? '');
    $telephone = nettoyer($_POST['telephone'] ?? '');
    $email     = nettoyer($_POST['email'] ?? '');
    $password  = nettoyer($_POST['password'] ?? '');
    $ameliorer = nettoyer($_POST['ameliorer'] ?? '');

    // Hachage du mot de passe (optionnel)
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Préparation et insertion
    $stmt = $pdo->prepare("INSERT INTO contacts (nom, prenom, telephone, email, password, ameliorer) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $prenom, $telephone, $email, $passwordHash, $ameliorer]);

    echo "OK"; // réponse pour JS
} else {
    echo "Erreur : formulaire non soumis correctement.";
}
?>
