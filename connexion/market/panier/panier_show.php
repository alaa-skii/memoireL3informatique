<?php
session_start();
?>
<script>
function acheter(id_prod, btn)
{
    let ok=confirm("tu es sur pour acheter la commande !!");
    if(ok===true)
    {
    let container = btn.closest(".container");

let input = container.querySelector(".inputQue");
    let qte = parseInt(input.value);

    // ✔️ نجيب السعر من data-price
    let prixElement = container.querySelector(".prixTotale");
    let prix_unitaire = parseFloat(prixElement.dataset.price);

    let prix_total = prix_unitaire * qte;
 console.log("qte =", qte);
    console.log("prix total =", prix_total);

    fetch("panierAcheterBDD.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body:
            "id_produite=" + id_prod +
            "&prix_total=" + prix_total+
             "&qte=" + qte
    });
    }
    else{
        return;
    }
}
    
        function updateQte(id_prod,qte,prix_totale)
    {
        fetch("updateQuantity.php",{
            method:"POST",
            headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
         body: "id_produite=" + id_prod + "&quantity=" + qte + "&prix_totale=" +prix_totale
        }

        )
        .then(function(res){
            return res.text();
        }).then(function(data){

        })
    }
function more(btn,id_prod,prix_prod)
{
    let prix_totale=prix_prod;
let input=btn.parentElement.querySelector(".inputQue");//الاينبوت الخاص بالزر المضغوط عليه 
let qte=parseInt(input.value);
qte=qte+1;
input.value=qte;
console.log("more clicked", btn, id_prod);

// let qteText = document.getElementById("p"+id_prod);
let qteText = document.querySelector(`[data-id="${id_prod}"]`);  
qteText.innerText = "qte: " + qte;

prix_totale=qte*prix_prod;
let prixTotaleText=document.querySelector(`[data-id="T${id_prod}"]`);
  prixTotaleText.innerText="prix totale de produite: "+prix_totale;

updateQte(id_prod,qte,prix_totale);
}
function less(btn,id_prod,prix_prod)
{
let input=btn.parentElement.querySelector(".inputQue");//الاينبوت الخاص بالزر المضغوط عليه 
let qte=parseInt(input.value);
if(qte<=1)
{
    if(confirm("Supprimer ce produit ?")) {
   fetch("deleteProduite.php",{
    method:"POST",
    headers:{
       "Content-Type":"application/x-www-form-urlencoded"
    },
    body: "id_produite="+id_prod
}).then(res => res.text())
    .then(data => {
        console.log(data);
        btn.closest(".container").remove(); // حذف من الصفحة
    });
    
}
else{
    return;
}


}
else{
    qte=qte-1;
input.value=qte;

 //let qteText = document.getElementById("p"+id_prod);
 let qteText = document.querySelector(`[data-id="${id_prod}"]`); 
 qteText.innerText = "qte: " + qte;

prix_totale=qte*prix_prod;
let prixTotaleText=document.querySelector(`[data-id="T${id_prod}"]`);
  prixTotaleText.innerText="prix totale de produite: "+prix_totale;

updateQte(id_prod,qte,prix_totale);
}
}
//inputs

document.addEventListener("DOMContentLoaded", function(){

    let inputs = document.querySelectorAll(".inputQue");//inputs=array

    inputs.forEach(function(input){
        input.addEventListener("input", function(){
//(thisهدا هو الايلمنت الي يعتبر ).addEvenetListener.....
            let qte = parseInt(this.value);//this="input"//this use only in the addEvenetListeners للاشارة على العنصر الدي تم الضغط عليه او الدي نحن فيه من بين العناصر الكثيرة كالمنتجات 

            if(isNaN(qte) || qte <= 1){
                qte = 1;
                this.value = 1;
            }
        
        let id_prod = this.dataset.id;//this is "input in parmetre of eventlistener function"
let qteText = document.querySelector(`[data-id="${id_prod}"]`); 

let prixTotaleElement = document.querySelector(`.prixTotale[data-id="T${id_prod}"]`);
let prix_prod = parseFloat(prixTotaleElement.dataset.price);

let prix_totale=prix_prod*qte;

 qteText.innerText = "qte: " + qte;
 document.querySelector(`[data-id="T${id_prod}"]`).innerText = "prix totale de produite: "+prix_totale;
updateQte(id_prod,qte,prix_totale); 
        });

   
    });

});
    </script>
<html>
    <head><link rel="stylesheet" href="panier_show.css"></head>
    <body>
<?php
$id_cl=$_SESSION['id_user'];

include("../../testeconexion.php");
$res=$con->query("SELECT id_panier FROM panier WHERE id_client=$id_cl");
$panier=$res->fetch_assoc();
$id_panier=$panier["id_panier"];

$ress=$con->query("SELECT p.nom_prod, p.prix_prod,p.image, pc.quantity, p.id_produite, pc.prix_totale
FROM panier_content pc
JOIN produite p ON pc.id_produite = p.id_produite
WHERE pc.id_panier = $id_panier");

while($row=$ress->fetch_assoc())
    {
   echo "
   <div class='container'>
   
    <div class='div1'><img src=../imagesProduits/".$row['image']."></div>

    <div class='div2'>
<p>nom: ".$row['nom_prod']."</p>
<p >prix: ".$row['prix_prod']."</p>
<p  class='qteTotale' data-id='".$row['id_produite']."'>qte: ".$row['quantity']."</p>
<p class='quantity'><button class='buttonIncrement' onclick='less(this,".$row['id_produite'].",".$row['prix_prod'].")'>-</button><input class='inputQue' type='text' value='".$row['quantity']."' data-id='".$row['id_produite']."'><button class='buttonIncrement' onclick='more(this,".$row['id_produite'].",".$row['prix_prod'].")'>+</button></p>
    </div>

    <div class='div3'>
    <p class='prixTotale' data-id='T".$row['id_produite']."'  data-price=".$row['prix_prod'].">prix totale de produite: ".$row['prix_totale']."</p>
    <button class='acheter' onclick='acheter(".$row['id_produite'].",this)'>acheter</button>
    </div>
    </div>

   
";
    }
    /*   echo "Nom: " . $row['nom_prod'] . "<br>";
    echo "Prix: " . $row['prix_prod'] . "<br>";
    echo "Quantity: " . $row['quantity'] . "<br>";
    echo "----------------------<br>";*/
?>
 



</body>
    </html>