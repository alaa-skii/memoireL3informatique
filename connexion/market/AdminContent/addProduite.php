<?php
$body=file_get_contents("php://input");//data from body in fetch method //echo $body; {"name":"Alaa","age":20}
$data = json_decode($body, true);//like $_post in form php when method=post//decode transfert json to php array//true=>json to array
/* php associative array مصفوفة المفاتيح 
$data = [ 
    "name" => "pc",
    "prix" => 1000
];
*/

if (isset($data['name'])) {
    $name = $data['name'];
} else {
    $name = '';
}
if (isset($data['prix'])) {
    $prix = $data['prix'];
} else {
    $prix = '';
}
if (isset($data['image'])) {
    $image = $data['image'];
} else {
    $image = '';
}

include("....//testeconexion.php");

$con->query("INSERT INTO produite(nom_prod,prix_prod,image) VALUES('$name','$prix','$image')");

echo "gg";
?>

