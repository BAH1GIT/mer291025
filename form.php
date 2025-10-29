<?php
include_once("header.php");
include_once("conDb.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//verification des input

$required = ['Nom', 'Prenom', 'Email', 'Tel', 'Sexe', 'Age', 'motPasse', 'Adresse'];
foreach ($required as $field) {
    if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
       echo "Le champ $field est requis.";
    }
}
//declaration

$Nom = trim(strip_tags($_POST['Nom']));
$Prenom = trim(strip_tags($_POST['Prenom']));
$Email = trim(strip_tags($_POST['Email']));
$Tel = trim(strip_tags($_POST['Tel']));
$Sexe = trim(strip_tags($_POST['Sexe']));
$Adresse = trim(strip_tags($_POST['Adresse']));
$motPasse = $_POST['motPasse'];
$dateNaissance = $_POST['Age'];

// Validation détaillée
if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
    echo "Email invalide.";
}

if (!preg_match('/^[0-9+\s\-\(\)]{6,20}$/', $Tel)) {
    echo "Numéro de téléphone invalide.";
}

if (strlen($motPasse) < 8) {
    echo "Le mot de passe doit contenir au moins 8 caractères.";
}

// Calcul de l'âge depuis la date de naissance
$date = DateTime::createFromFormat('Y-m-d', $dateNaissance);
if (!$date) die("Date de naissance invalide.");
$today = new DateTime();
$Age = $today->diff($date)->y;

try {
    $query = $db->prepare('SELECT id FROM clients WHERE Email = :Email LIMIT 1');
    $query->execute([':Email' => $Email]);
    if ($query->fetch()) {
        echo "Un compte avec cet e-mail existe déjà.";
    }

    $query = $db->prepare('SELECT id FROM clients WHERE Tel = :Tel LIMIT 1');
    $query->execute([':Tel' => $Tel]);
    if ($query->fetch()) {
        echo "Un compte avec ce numéro de téléphone existe déjà.";
    }
    // Calcul de l'âge depuis la date de naissance
    $date = DateTime::createFromFormat('Y-m-d', $dateNaissance);
    if (!$date)
        die("Date de naissance invalide.");
    $today = new DateTime();
    $Age = $today->diff($date)->y;

    $hash = password_hash($motPasse, PASSWORD_DEFAULT);
    // Insertion en base
    $query = $db->prepare('
        INSERT INTO clients (Nom, Prenom, Email, Tel, Sexe, Age, motPasse, Adresse,date_inscription)
        VALUES (:Nom, :Prenom, :Email, :Tel, :Sexe, :Age, :hash, :Adresse, NOW())'
    );
    $query->execute([
        ':Nom' => $Nom,
        ':Prenom' => $Prenom,
        ':Email' => $Email,
        ':Tel' => $Tel,
        ':Sexe' => $Sexe,
        ':Age' => $Age,
        ':Adresse' => $Adresse,
        ':hash' => $hash
    ]);
    header('location:index.php');
} catch (PDOException $e) {
    echo "erreur d'inscription", $e->getMessage();
    die();
}


}?>


<link rel="stylesheet" href="form.css">

<div class="form_area col-6 d-flex justify-content-center">
    <div class="container">
        <h1 class="mb-3 mt-3 text-center">Page Editer</h1>

        <div class="form_area">
            <p class="title1">S'inscrire</p>
            <form action="" method="post">
                <div class="form_group">
                    <label class="sub_title" for="Nom">Nom</label>
                    <input placeholder="Entrer votre Nom" id="Nom" name="Nom" class="form_style" type="text">
                </div>
                <div class="form_group">
                    <label class="sub_title" for="Prenom">Prenom</label>
                    <input placeholder="Entrer votre Prenom" id="Prenom" name="Prenom" class="form_style" type="text">
                </div>
                <div class="form_group">
                    <label class="sub_title" for="Email">Email</label>
                    <input placeholder="Entrer votre Email" id="Email" name="Email" class="form_style" type="email">
                </div>
                <div class="form_group">
                    <label class="sub_title" for="Tel">Tel</label>
                    <input placeholder="Entrer votre Tel" id="Tel" name="Tel" class="form_style" type="text">
                </div>
                <div class="form_group">
                    <label class="sub_title" for="Sexe">Sexe</label>
                    <input placeholder="Entrer votre Sexe" id="Sexe" name="Sexe" class="form_style" type="text">
                </div>
                <div class="form_group">
                    <label class="sub_title" for="Age">Age</label>
                    <input placeholder="Entrer votre Age" id="Age" name="Age" class="form_style" type="date">
                </div>

                <div class="form_group">
                    <label class="sub_title" for="Adresse">Adresse</label>
                    <input placeholder="Entrer votre Adresse" name="Adresse" class="form_style" type="text">
                </div>
                <div class="form_group">
                    <label class="sub_title" for="motPasse">motPasse</label>
                    <input placeholder="Entrer votre motPasse" id="motPasse" name="motPasse" class="form_style"
                        type="password">
                </div>

                <div>
                    <p class="text-decoration-none d-flex justify-content-center">
                        <button type="submit" class="bg  mx-1 btn1 border-0">Submit</button>
                        <a href="index.php" class="bg2 mx-1 btn1 text-decoration-none ">Retour</a>
                    </p>

                    <p class="text-decoration-none">Avez vous un compte? <a class="link" class="text-decoration-none"
                            href="#">Connection!</a></p>
                </div>

            </form>