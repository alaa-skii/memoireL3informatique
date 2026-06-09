<?php
session_start();

include("../../testeconexion.php");
$id_produite=$_POST['id_produite'];
$qte = $_POST['quantity'];
$prix_totale=$_POST['prix_totale'];

$id_cl = $_SESSION['id_user'];
$res = $con->query("SELECT id_panier FROM panier WHERE id_client=$id_cl");
$panier = $res->fetch_assoc();
$id_panier = $panier['id_panier'];

$con->query("
    UPDATE panier_content 
    SET quantity = $qte, 
    prix_totale=$prix_totale
    WHERE id_panier = $id_panier 
    AND id_produite = $id_produite
");
?>