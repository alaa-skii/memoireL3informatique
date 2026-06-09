<html>
    <head><link rel="stylesheet" href="clients.css" ></head>
    <body>
      <h1 id="titre">les utulisateurs</h1>
     <div id="contenaire">
         <h1 id="titres">information sur les utulisateurs</h1>
        <div id="scroll">
        <table >
           
            <tr>
    <td>id</td><td>les utulisateurs</td><td>email</td><td>num_telephone</td><td>role</td>
      </tr>
      <?php
          include("../../testeconexion.php");
    $res=$con->query("SELECT * FROM connexion ");

    while($row=$res->fetch_assoc())
        {
  echo "<tr>
   <td>".$row['id']."</td> <td>".$row['user']."</td><td>".$row['email']."</td><td>".$row['num_tel']."</td><td>".$row['role']."</td>
      </tr>";
        }
      ?>
        </table>

</div>
     </div>   
    </body>
    </html>