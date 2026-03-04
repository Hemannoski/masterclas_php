<?php

    
    //déclaration de nos variables de connexion en ligne hebergeur byethost6.com
    // $serveur="sql210.byethost6.com";
    // $login="b6_41118123";
    // $pass="benediction@@@";
    // $dbname="b6_41118123_presentation_db";

    // déclaration de nos variables de connexion en local
    $serveur="localhost";
    $login="root";
    $pass="";
    $dbname="presentation_db";

    

    try {
        //le test de la connexion à notre base de données si toutes les données o  nt été bien renseignées
        $connexion= new PDO("mysql:host=$serveur;dbname=$dbname;charset=utf8;", $login, $pass);
        $connexion-> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
        //affichage d'une erreure au cas où une variable n'a pas été bien déclarée
    } catch (PDOException $e) {
        Die('Echec de la connexion : '.$e->getMessage());
    }


?>