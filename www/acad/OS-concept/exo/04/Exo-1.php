<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise 1 : Partitions contiguës Siamoises (Buddy system)</h3>


<ol>
<li>Soit une mémoire de 4 Go à l'état Initial.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Nous disposons d'une file d'attente de 4 processus P1 (30 Mo), P2 (147 Mo), P3 (745 Mo), P4 (75 Mo)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Calculer les tailles de Partitions contiguës Siamoises allouées à ces processus
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=04/Exo-1&mode=on">+ </a>Correction<BR>