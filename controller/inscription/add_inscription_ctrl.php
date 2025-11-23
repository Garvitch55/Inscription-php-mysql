<?php
//l'import du PHP DATA OBJECT
// pdo sécurise la plus grosse faille d'internet :l'injection SQL
require_once __DIR__ . '/../pdo.php';
//fichier qui ajoute les enfant dans la base de données

// Formulaire en get 
//Les donnés vont dans l'URL (UNIFORM RESSORCE LOCATOR)
//l probleme pour un formulaire get est limiter par 2000 caractère
// cas d'usage => recher ou filtres.

//FORMULAIRE EN POST
//LEs donnés vont dans le corps de la requêtes
//Données illimité.
//cas d'utilisation => connexion , formulaire ou envoie de ficher 

//on vérifie que c'est bien une requête en POST
//$_SERVER est une superglobale

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //ici on contonue le code car ou n(a envoyer notre formulaire en post 

    //on récupère les données et on les nettoie .
    //nouvelle super global => $_POST
    //C'est une tableau associatif qui contient toutes les données de vos inputs.
    // echo '<pre>';
    // var_dump($_POST['birthdate']);
    // echo '</pre>';
    //on envlève les potentiel espaces en trop, mais pour éviter les "NULL" on utilisera un opérateur de coaléseance des "NULLS"

    //Ici si $_POST['firstname'] est null alors il deviendra '' (une chaine vide) si il n'est pas null il gardera sa valeur, par exemple "Jean-michelle"
    $lastname = trim($_POST['lastname'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $birthdate = ($_POST['birthdate'] ?? '');
    $phone = ($_POST['phone'] ?? '');
    $city = ($_POST['city'] ?? '');

    //On va vérifier que les valeur ne soit pas vide , si au moins une est vide on retourne au formulaire aec un message d'erreur
    if (
        empty($lastname) ||
        empty($firstname) ||
        empty($email) ||
        empty($birthdate)
    ) {
        // Je retourne dans le formulaire, car une données est "vide".
        //de plus je vais ajouter une erreur en GET
        header("Location: ../../views/homepage.php?status=danger&message=Les champs Nom, Prénom, Email et Date de naissance sont obligatoires.");
        exit;
    }

    //Verification que l'age des enfants enregistrer.
    //on na besoin de la date d'aujourd'hui pour pouvoir comparer la date de naissance
    $today = new DateTime();
    //Ensuite on a besoin de la date de naissance du mioche 
    $birthdateObj = DateTime::createFromFormat('Y-m-d', $birthdate);
    //on va calculer la difference
    //cepandant par defaut il ne sait pas ce qu'on veut , nous on veux le nombre d'année 'y'
    $age = $today->diff($birthdateObj)->y;
    if ($age <= 13) {
        header("Location: ../../views/homepage.php?status=danger&message=Vous devez être agé(e) de 13 ans au minium");
        exit;
    }

    // Vérfication du bon format avec regex
    // Email
    if (!empty($email) && !preg_match("/^[\w.-]+@[\w.-]+\.[a-zA-Z]{2,6}$/", $email)) {
        $errors[] = "L'email n'est pas valide.";
    }

    // Téléphone (exemple pour France : 10 chiffres)
    if (!empty($phone) && !preg_match("/^0[1-9]\d{8}$/", $phone)) {
        $errors[] = "Le numéro de téléphone doit être un numéro français valide à 10 chiffres.";
    }

    // Contrôle si le mail est déjà est déjà utilisé
    if (!empty($email)) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscrits WHERE email = ?");
        $stmt->execute([$email]);
        $count = $stmt->fetchColumn();
        if ($count > 0) {
            $errors[] = "Cet email est déjà utilisé.";
        }
    }

    // Gestion des erreurs
    if (!empty($errors)) {
        // On combine toutes les erreurs en une seule chaîne
        $errorMessage = implode(' | ', $errors);
        // Redirection vers le formulaire avec message
        header("Location: ../../views/homepage.php?status=danger&message=" . urlencode($errorMessage));
        exit; // Arrêt du script
    }

    //On va mettre les donnés dans la base de donnés.
    //Appel de pdo.php

    try {
        $pdo = new PDO(
            "mysql:host=127.0.0.1;port=3306;dbname=inscription;charset=utf8",
            "root",
            "Admin123!"
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // on écrit la requêe sql dans une variable .
        $sql = "INSERT INTO inscrits (lastname, firstname, email, birthdate, phone, city ) VALUES (?,?,?,?,?,?)";
        //On prépare la requete SQL
        $stmt = $pdo->prepare($sql);
        //On envoie les donnés dans la requte qui remplace le binding (les '?') et ensuite on execute
        //DANS UN EXECUTE ON MET TOUT LE TEMPS UN TABLEAU, MEME SI IL Y A QU'UNE DONNÉE!!
        $stmt->execute([
            $lastname,
            $firstname,
            $email,
            $birthdate,
            $phone,
            $city
        ]);
        header("Location: ../../views/homepage.php?status=success&message=Inscription ajouter avec succès");
        exit;
    } catch (PDOException $e) {
        //ici on attrape l'erreur pour pouvoir l'envoyer dans le systeme de message qui se trouve dans le formulaire
        $error = $e->getMessage();
        header("Location: ../../views/homepage.php?status=danger&message=$error");
        exit;
    }
} else {
    //On est ejecter du script si on accède autrement que par la page 
    header("Location: ../../index.php");
    exit;
}
