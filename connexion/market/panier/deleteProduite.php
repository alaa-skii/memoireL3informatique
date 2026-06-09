<?php
session_start();
include("../../testeconexion.php");

$id_prod = $_POST['id_produite'];
$id_cl = $_SESSION['id_user'];


$r = $con->query("SELECT id_panier FROM panier WHERE id_client=$id_cl");
$panier = $r->fetch_assoc();
$id_panier = $panier['id_panier'];

// حذف المنتج من panier_content
$con->query("DELETE FROM panier_content  WHERE id_panier=$id_panier AND id_produite=$id_prod");
echo "deleted";
?>