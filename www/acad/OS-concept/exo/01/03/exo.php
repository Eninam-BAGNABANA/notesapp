<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercice 02 : RAM Amount</h3>



<ol>
<li>Trouver la taille maximale théorique de la RAM nécessaire pour un CPU de 32 bits
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Trouver la taille maximale théorique de la RAM nécessaire pour un CPU de 64 bits
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="...&mode=on"><button id="sectionbutton2">Correction</button></a><BR>