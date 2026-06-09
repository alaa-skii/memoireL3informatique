<script>
 
document.addEventListener("DOMContentLoaded", function () {

    let el = document.getElementById("number_panier");

    if (!el) return;

    let count = localStorage.getItem("cmpt");

    if (count === null) {
        count = 0;
        localStorage.setItem("cmpt", 0);
    }

    el.innerText = parseInt(count);
});
function updatePanier()
{
       let count=localStorage.getItem("cmpt");
       count=parseInt(count);  
 count=count+1;
 localStorage.setItem("cmpt",count);
   
 document.getElementById("number_panier").innerText=count;

}

function panier(id)
{
    fetch("../panier/panier.php?id="+id)
    .then(
        function(res){
            return res.text();
        }
    )
    .then(
        function(data){
            console.log(data);
            updatePanier();
        }
    )
}
    </script>
<html>
    <head> <link rel="stylesheet" href="produits.css"></head>
    <body>

        <?php include("../entete/entete.html");?>

        <?php
        include("../../testeconexion.php");
        ?>
        <div id="container"></div>
<button id="panierButton" onclick="window.location.href='../panier/panier_show.php'">
    <img id="panier" src="panier.png">
      <span id="number_panier">0</span>
</button>
        

          <script>
            let produits={};
            fetch("getProduits.php")
            .then(function(res)
        {
            return res.json();
        })
        .then(data=>{
            produits=data;
            container=document.getElementById("container");
            container.innerHTML="";
            for(let i=0;i<produits.length;i++)
            {
let p=produits[i];
container.innerHTML=container.innerHTML+`<div class='div1'>
                    <img id='imgdiv' src='../imagesProduits/${p.image}'>
                    <p id='p1'>${p.nom}</p>
                    <p id='p2'>${p.prix} DA</p>
                    <p id='p3'><button onClick=" window.location.href='payement.php?id_code=${p.id}'" class="achat">acheter</button> <button class="achat" onClick="panier(${p.id})">ajouter panier</button></p>
                    </div>`
            }
        })
        .catch(err => console.error("Erreur fetch:", err));
            </script>
        <?php
include("../help/help.html");
?>

</body>
    </html>