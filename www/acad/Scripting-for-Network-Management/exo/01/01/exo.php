<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE 01:</h3>



<ol>
<li>Ecrire un script qui affiche "Bravo" à l'écran
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=01/01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>