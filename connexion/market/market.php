<?php
session_start();
$name=$_SESSION['user'];
$role=$_SESSION['role'];

?>
<html>
    <head><link rel="stylesheet" href="market.css"></head>
<body style="color: black;">
            <?php
        include("entete/entete.html");
        echo "<p id='adminP'>bonjour $name</p>";
        if($role==="admin")
            {
              
       // <button type="submit">table admin</button>
  
                echo " <form action='AdminContent/admin.php' method='get'><button type='submit' id='adminButton' >table admin</button>  </form>";
              
            }
        ?>
        <button id='adminButton' onClick="log_out()">log out</button>


    <div id="vide"></div>
<?php
//echo"<h1>bienvenu mr $name</h1>";
?>
<div class="photos"><img class="img1" src="images/fashion-set-young-boy.jpg"> </div></div>
<div class="photos"><img class="img1" src="images/top-view-composition-different-traveling-elements.jpg"> </div>
<div id="a"><p id="p1">click moi -_-</p></div>
 <div class="photosolo"><img class="img1" src="images/top-view-composition-different-traveling-elements.jpg"> </div>
<div class="photos"><img class="img1" src="images/bel-homme-portant-lunettes-soleil-debout-mur-gris_171337-14983.jpg"> </div>
<div class="photos"><img class="img1" src="images/fashion-portrait-young-beautiful-man.jpg"> </div>
      <?php
        include("help/help.html");
        ?>
</body>
</html>
