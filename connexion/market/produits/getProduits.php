<?php

  header('Content-Type: application/json');

 include("../../testeconexion.php");
$res=$con->query("SELECT * FROM produite");
$produits=[];
while($row=$res->fetch_assoc())
{
  $produits[]=[//$produits[]= اضف هدا العنصر الى اخر المصفوفة
    'id'=>$row["id_produite"],
     'nom'   => $row['nom_prod'],
        'prix'  => $row['prix_prod'],
        'image' => $row['image']
  ];
 
}
      
echo json_encode($produits); //يحول المصفوفة الى جيسون اوبجكت      
//echo json_encode(["a"=>1]);  --->      {"a":1}    
            ?>
