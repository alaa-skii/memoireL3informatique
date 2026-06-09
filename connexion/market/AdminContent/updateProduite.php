<?php

$body=file_get_contents("php://input");
$data=json_decode($body,true);
if(isset($data['id_prod']))
    {
$id=$data['id_prod'];
    }
    else{
$id='';
    }
    if(isset($data['prix']))
        {
$prix=$data['prix'];
        }else{
$prix='';
        }

include("../../testeconexion.php");

$res=$con->query("UPDATE produite set prix_prod='$prix' WHERE id_produite=$id");
if(!$res){
    echo "Error: " . $con->error;
}else{
    echo "Updated successfully";
}
?>