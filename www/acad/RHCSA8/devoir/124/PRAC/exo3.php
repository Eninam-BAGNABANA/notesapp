<?php if (isset($i)) ; else $i=2;  ?>
<?php if (isset($mode)) ; else $mode="";  ?>

<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Logical Volumes  (5 Points)</h3>



<ol>
<li>Ajouter sur votre système RHEL8.1,  3 HDD SATA de 500 Go
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Utilisez ces 3 HDD pour créér un volume logique de 1,5 To (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Formater le volume en XFS (1 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Monter le volume logique dans le répertoire /SPACE/ (0.5 Point)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Exécuter la commande "lsblk" puis faire une capture (2.5 Points)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
[Capture]<br>
Les 3 disques SATA (1 Point)<br>
Configuration LVM (1 Point)<br>
Le Volume monté (0.5 Point)<br>

	</font><br><br>';     }   ?>

</ol>