<html>
    <head><link rel="stylesheet" href="clients.css" ></head>
    <body>
      <h1 id="titre">les demandes</h1>
     <div id="contenaire">
         <h1 id="titres">les demandes de clients</h1>
        <div id="scroll">
        <table >
           
            <tr>
    <td>id</td><td>id_client</td><td>id_produit</td><td>le prix totale</td>
      </tr>
      <?php
          include("../../testeconexion.php");
    $res=$con->query("SELECT * FROM commande ORDER BY id ASC");

    while($row=$res->fetch_assoc())
        {
  echo "<tr>
   <td>".$row['id']."</td> <td>".$row['id_client']."</td><td>".$row['id_produite']."</td><td>".$row['prixTotale']."</td>
      </tr>";
        }
      ?>
        </table>

</div>
     </div>   
    </body>
    </html>