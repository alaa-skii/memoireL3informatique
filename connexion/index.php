<?php //query
session_start();

if (isset($_SESSION["user"])) {//if not log out
    header("Location: market/market.php");
    exit();
}
?>

<html>
    <head><link rel="stylesheet" href="connexion.css"></head>
    <body>
        <?php
        $test=false;
        if(isset($_POST["connexion"]))
        {
            $email=$_POST["email"];
            $password=$_POST["password"];
            include("testeconexion.php");
            $stmt=$con->prepare("SELECT * FROM connexion WHERE email=?");
            $stmt->bind_param("s",$email);
            $stmt->execute();
            $res=$stmt->get_result();
           
            if($res->num_rows>0)
                {
                     $row=$res->fetch_assoc();
                     
        if(password_verify($password,$row["password"]))
            {

    $_SESSION["id_user"]=$row["id"]; 
 $_SESSION["user"]=$row["user"]; 
 $_SESSION["role"]=$row["role"];
 $test=true;

//create panier
$check=$con->query("SELECT id_client FROM panier WHERE id_client=$row[id]");
if($check->num_rows==0)
    {
$res=$con->query("INSERT INTO panier(id_client) VALUES($row[id])");
    }
   
//
  header("Location:market/market.php") ; 
  exit();
   }
}
            
            if($test==false)
            {
echo"<h3>email ou mot de pass incorecte</h3>";
            }
        }
        ?>
<h1>market e-commerce</h1>
<form method="post" action="">
<div id="connexion">
    <h2>connexion</h2>
    <div class="emailAndPassword"><p class="email">email:</p> <input type="email" placeholder="entrer votre email" class="email" name="email"></div>
    <div class="emailAndPassword"><p class="password">mot de pass:</p> <input type="password" placeholder="entrer votre mot de pass" class="password" name="password"></div>
    <p ><input type="submit" class="buttons" value="connexion" name="connexion"> <a href="nouvelleConnexion/nouvelleConnexion.php" id="button">nouvelle connexion</a></p>
    
</div>
</form>
    </body>
</html>