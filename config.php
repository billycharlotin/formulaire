<?php
 $host="localhost";
 $port="3307";
 $dbname="formulaire";
 $username="root";
 $password="1996";

 try{
    $pdo=new PDO("mysql:host=$host;port=$port;dbname=$dbname",$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 }catch(PDOException $e){
    echo "Erreur".$e->getMessage();
 }
 