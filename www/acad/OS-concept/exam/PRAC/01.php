<?php if (isset($i)) ; else $i=0;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>

<h3>Exercice <?php $i++; echo "$i"   ?>: Windows OS Environment  (10 Points)</h3>

<ol>
<li>Installer une VM Windows et nommer le système par votre nom de famille.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher les informations systèmes montrant le système installé, le nom du système, le processeur et le type du système.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>En mode CLI, afficher la liste des disques<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la liste des Processus<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la liste des services<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer un nouvel utilisateur en choisissant un nom de votre choix<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la fréquence de votre CPU ainsi que le nombre de coeurs et de processeurs logiques<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la taille de votre RAM ainsi que la taille de la mémoire paginée<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher vos volumes ainsi que les systèmes de fichiers utilisés sur ces volumes<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la version du noyau de votre système<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<?php if (isset($i)) ; else $i=0;  ?> 
<a target="_blank" href ="index.php?exam=PRAC/01&mode=on">Correction</a><BR>