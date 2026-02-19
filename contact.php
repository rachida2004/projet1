<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="contact.css">
</head>
<body>
    <?php include("entete.php"); ?>
<?php include("menu.php"); ?>
    <p>CONTACTEZ-NOUS</p> 
<form id="contactForm" method="post" action="traitement.php">

<p></p> 
<p><label>entrez votre nom</label>  <input type="text" name="nom" id="nom" required
/> <br></p> 
<p><label>entrez votre prenom</label>  
<input type="text" name="prenom" id="prenom" required>  
<br></p>

<p><label>entrez votre numero <br>de téléphone</label> 
<input type="tel" name="telephone" id="telephone">
 </p> 
<p><label>entrez votre email</label>  <input type="email" name="email" id="email" required
/> <br></p> 
<p><label>entrez votre mot de passe</label>  <input type="password" name="password" id="password" required
/> <br></p> 
<p><label for="ameliorer"> 
Avez-vous des idées à me proposer pour ameliorer mon site ? <br>si oui commenter
</label> 
<br /> 
<textarea name="ameliorer" id="ameliorer" rows="10" cols="30"> </textarea></p> 
<button type="submit"> Envoyer</button>
</form>
<div id="message"></div>

<script>
// Vérification JS avant envoi
document.getElementById('contactForm').addEventListener('submit', function(e){
    e.preventDefault();
    document.getElementById('contactForm')


    let nom = document.getElementById('nom').value.trim();
    let prenom = document.getElementById('prenom').value.trim();
    let email = document.getElementById('email').value.trim();
    let tel = document.getElementById('telephone').value.trim();
    let password = document.getElementById('password').value.trim();

    let erreurs = [];

    if(nom === '') erreurs.push("Le nom est obligatoire.");
    if(prenom === '') erreurs.push("Le prénom est obligatoire.");
    if(email === '') erreurs.push("L'email est obligatoire.");
    else {
        let regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!regexEmail.test(email)) erreurs.push("Email invalide.");
    }
    if(tel !== '') {
        let regexTel = /^[0-9]{8,15}$/;
        if(!regexTel.test(tel)) erreurs.push("Téléphone invalide (8 à 15 chiffres).");
    }
    if(password === '') erreurs.push("Le mot de passe est obligatoire.");

    if(erreurs.length > 0){
        alert(erreurs.join("\n"));
        return false;
    }

    // Envoi via fetch vers traitement.php
    let formData = new FormData(this);

    fetch('traitement.php', {method: 'POST', body: formData})
    .then(response => response.text())
    .then(data => {
        document.getElementById('message').innerHTML = "✅ Votre formulaire a été envoyé avec succès ! Merci de votre retour.";
        document.getElementById('message').style.display = 'block';
        document.getElementById('contactForm').reset();
    })
    .catch(err => {
        document.getElementById('message').innerHTML = "❌ Une erreur est survenue. Veuillez réessayer.";
        document.getElementById('message').style.display = 'block';
    });

});
</script>
  
</body>

 <?php include("pied_de_page.php"); ?> 