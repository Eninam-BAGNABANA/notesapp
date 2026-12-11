<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Présentation Formes d'attaque</h3>

<ol>
<li>Faire une présentation en salle de la forme d'attaque attribuée au groupe.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Faire une présentation générale, une démo d'attaque et une solution de protection contre l'attaque.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Produire et soumettre une documentation.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=01&mode=on"><button id="sectionbutton2">Correction</button></a><BR>