<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercice 2 : Tâches Basiques en CLI et en GUI sous Linux (Ubuntu)</h3>

Illustrez l'exécution des Tâches basiques ci-dessous en CLI puis GUI<br><br>


<ol>
<li>Gestion des fichiers<br>
	(Navigation, création, copie, déplacement, suppression, Liens symboliques et physiques, Edition, ...)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Gestion des disques<br>
	(Liste, Partitionnement, Formatage, Montage et démontage, ...)<br><br>


	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Gestion des services et Processus<br>
	(Liste, Arrêt, démarrage, ...)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=03/02/exo&mode=on">+ </a>Correction<BR>