<?php
session_start();
include("../../testeconexion.php");
$id_cl = $_SESSION['id_user'];
$id_produite=$_POST['id_produite'];
$prix_total=$_POST['prix_total'];
$r=$con->query("INSERT INTO commande(id_client,id_produite,prixTotale) VALUES('$id_cl','$id_produite','$prix_total')");


$qte=$_POST['qte'];
echo  "la qte= ".$qte;
?>