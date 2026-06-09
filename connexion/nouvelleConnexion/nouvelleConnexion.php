<html>
    <head><link rel="stylesheet" href="nouvelleConnexion.css"></head>
    <body>

    <?php
if(isset($_POST["registrer"]))
{
    if(empty($_POST["email"])|| empty($_POST["password"])|| empty($_POST["user"])|| empty($_POST["date"])|| empty($_POST["tel"]))
    {
        echo"<h3 >champ vide !</h3>";
    }else{
      $email= $_POST["email"];
        $password= $_POST["password"];
        $hash=password_hash($password,PASSWORD_DEFAULT);//fonction de hashage
        $user= $_POST["user"];
        $date= $_POST["date"];
         $tel= $_POST["tel"];
         $role='non';
        include("testeconexion.php");
        
        
        $stmt=$con->prepare("INSERT INTO connexion(email,password,user,date,num_tel,role) VALUES(?,?,?,?,?,?)");
        $stmt->bind_param("ssssss",$email,$hash,$user,$date,$tel,$role);
        $stmt->execute();
    }
}
    ?>
    <h1>market e-commerce</h1>
<form method="post" action="">
<div id="nouvelleConnexion">
    <h2>nouvelle connexion</h2>
    <div class="emailAndPasswordAndUserName"><p id="email">email:</p> <input type="email" placeholder="entrer votre email" id="email" name="email"></div>
    <div class="emailAndPasswordAndUserName"><p id="password">mot de pass:</p> <input type="password" placeholder="entrer votre mot de pass" id="password" name="password"></div>
    <div class="emailAndPasswordAndUserName"><p id="user">user name:</p> <input type="text" placeholder="entrer user name" id="user" name="user"></div>
     <div class="emailAndPasswordAndUserName"><p id="date">date de naissance:</p> <input type="date"  id="date" name="date"></div>
     <div class="emailAndPasswordAndUserName"><p id="numTel">num du telephone:</p> <input type="text"  id="numTel" name="tel" ></div>
    <p ><input type="submit" id="button" value="registrer" name="registrer"> </p>
</div>
</form>
    </body>
</html>