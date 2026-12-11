<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Homework 04 - Compilation et Exécution de codes</h3>

Objectif : Expérimenter la portabilité avec un code semi-compilé et la compilation avec un code compilé

<h4>Instructions</h4>
- Faire une présentation en salle (En Groupes)<br>
- Soummettre une documenation et les fichiers exécutables (En Groupes par le chef de groupe)<br><br>


<ol>
<li>Ecrire  un code en language Java, générer un exécutable de ce code puis l'exécuter sur 3 différents OS (Linux, Windows, Mac OS).<br>
	Vous êtes libre de choisir le code à exécuter (Un exemple de code accompagne ce exercice)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Sur un système Windows, Ecrire un code en Language C, compiler puis exécuter le code<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Copier l'exécutable sur un système linux puis l'exécuter.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Sur le système Linux, Ecrire un code en Language C, compiler puis exécuter le code<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Copier l'exécutable sur un système Windows puis l'exécuter.<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Vous êtes libre de choisir le code en C à exécuter (Un exemple de code accompagne ce exercice)<br><br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=HMK-03/exo&mode=on">+ </a>Correction<BR>