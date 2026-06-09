<script>
function addProd() {
    let name = document.getElementById("inputText").value;
    let prix = document.getElementById("inputNumber").value;
    let image = document.getElementById("inputFile").files[0];

    let imageName = image.name; 

   fetch("addProduite.php", {
    method: "POST",
    headers: {
        "Content-Type": "application/json"
    },
    body: JSON.stringify({
        name: name,
        prix: prix,
        image: imageName
    })
})
.then(res => res.text())
.then(data => {
    console.log("RESPONSE:", data);
   
})
.catch(err => console.log(err));
}
function update(id_prod)
{
let input_prix=document.querySelector(`input[data-id="${id_prod}"]`).value;//ابحث عن عنصر input لديه data-id يساوي قيمة معينة
//=>or let prix=document.querySelector("input[data-id='"+id_prod+"']"); "input[data-id='" + id + "']";
console.log(id_prod);
console.log(input_prix);

fetch("updateProduite.php",{
method:"POST",
headers:{"content-type":"application/json"},
body:JSON.stringify({
    id_prod:id_prod,
    prix:input_prix
})
}).then(res => res.text())
.then(data => {
    console.log("UPDATE RESPONSE:", data);
})
.catch(err => console.log(err));

}
function deleteP(id_prod,btn)
{
  fetch("deleteProduite.php",{
method:"POST",
headers:{"content-type":"application/json"},
body:JSON.stringify({
    id_prod:id_prod
})
}).then(res => res.text())
.then(data => {
    console.log("UPDATE RESPONSE:", data);
    let row = btn.closest("tr");//اقرب عنصر اسمه ثي ار للزر
        row.remove();
})
.catch(err => console.log(err));
  
}
</script>
<html>
    <head><link rel="stylesheet" href="produits.css"></head>
    <body>
<h1 id="titre">les produits</h1>
<div id="contenaire">
    <div class="produit" data-cat="add prod">
<h1 class="titres">ajouter produite:</h1>
<p>le nom de produite :</p>
<input type="text" id="inputText">
<p >le prix de produite :</p>
<input type="number" id="inputNumber">
<p> choisir la photo de produite :</p>
<input type="file" id="inputFile"><br>
<button id="envoyer" onclick="addProd()">envoyer</button>
    </div>

    <div class="produit" data-cat="modifier and delete prod">
<h1 class="titres">affichier produits:</h1>
<div id="scroll">
<table>
  
    <?php
    include("../../testeconexion.php");
    $res=$con->query("SELECT * FROM produite");
    while($row=$res->fetch_assoc())
        {
        $id_prod=$row['id_produite'];
            echo "
            <tr >
             <td>id : ".$row['id_produite']."</td><td>".$row['nom_prod']."</td><td><input data-id='".$id_prod."' type='number' name='modifier' value='".$row['prix_prod']."'><button onclick='update(".$id_prod.")'>modifier</button></td><td><button onclick='deleteP(".$id_prod.",this)'>supprimer</button></td>
            </tr>
            ";
        }

    ?>
</table>
</div>
    </div>
</div>
    </body>
</html>



