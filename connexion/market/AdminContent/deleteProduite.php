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
   
include("../../testeconexion.php");

$res=$con->query("DELETE FROM produite  WHERE id_produite=$id");
if(!$res){
    echo "Error: " . $con->error;
}else{
    echo "delete successfully";
}
?>