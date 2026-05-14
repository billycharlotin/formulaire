
<?php
require "config.php";
$message="";


if(isset($_SERVER["REQUEST_METHOD"])=="POST"){
    $message="formulaire envoyer";
    
    //recuperer les données du formulaire envoyer

    $nom=htmlspecialchars($_POST["nom"]);
    $prenom=htmlspecialchars($_POST["prenom"]);
    $email=htmlspecialchars($_POST["mail"]);
    $mot_de_passe=$_POST["password"];

    // verifier si les données existes

    if(empty($nom)||empty($prenom)||empty($email)||empty($mot_de_passe)){
        $message="tout les champs sont obligatoires";
    }elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $message="email invalide";
    }elseif(strlen($mot_de_passe)<6){
        $message="mot_de_passe trop court";
    }else{
        $verify_email=$pdo->prepare(
            "SELECT * FROM utilisateurs WHERE email=?"
        );
        $verify_email->execute([$email]);
        if($verify_email->rowCount()>0){
            $message="emailexiste deja";
        }
        else{
            $mot_de_passe_hash=password_hash($mot_de_passe,PASSWORD_DEFAULT);
            $insert_utilisateur=$pdo->prepare(
                "INSERT INTO utilisateurs(nom,prenom,email,mot_de_passe)
                                  VALUES(?,?,?,?)"
            );
            $insert_utilisateur->execute([
                $nom,
                $prenom,
                $email,
                $mot_de_passe_hash
            ]);
            $message="compte creer avec succés";
        }
    } 

}
include "index.php";

