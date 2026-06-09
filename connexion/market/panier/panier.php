<?php
session_start();
$id_cl=$_SESSION['id_user'];

include("../../testeconexion.php");

$id_produite=$_GET["id"];
echo "id produite= ".$id_produite." and client ".$id_cl;
$res=$con->query("SELECT * FROM produite WHERE id_produite=$id_produite");
$row=$res->fetch_assoc();
$nom_prod=$row['nom_prod'];
$prix_prod=$row['prix_prod'];
echo " nom ".$row['nom_prod']." and prix  ".$row['prix_prod'];

$r=$con->query("SELECT id_panier FROM panier WHERE id_client=$id_cl");
$row_panier=$r->fetch_assoc();
$id_panier=$row_panier["id_panier"];

echo "id panier :".$id_panier;

$check=$con->query("SELECT * FROM panier_content where id_produite=$id_produite AND id_panier=$id_panier");
if($check->num_rows>0)
    {
$qte=$check->fetch_assoc();
$quantity= $qte["quantity"]+1 ;   

$re=$con->query("UPDATE panier_content SET quantity=$quantity WHERE id_panier=$id_panier AND id_produite=$id_produite");
    }else{

$re=$con->query("INSERT INTO panier_content(id_panier,id_produite,quantity,prix_totale) VALUES ($id_panier,$id_produite,1,$prix_prod)");//1=>$quantity

}
$rrr=$con->query("SELECT * FROM panier_content WHERE id_panier=$id_panier");
$row_panier=$rrr->fetch_assoc();
echo " id panier in content: ".$row_panier['id_panier']; 
?>