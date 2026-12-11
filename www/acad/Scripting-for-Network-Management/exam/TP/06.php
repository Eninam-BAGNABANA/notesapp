<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Travaux Pratiques 06: Ecrire une application en bash pour interroger la MIB</h3>


<ol>
<li>Ecrire un script en bash qui demande à l'utilisateur d'entrer l'adresse IP d'une machine.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ensuite un menu s'affiche pour préciser si c'est une machine Windows ou Linux.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Le choix de l'OS opéré un autre menu s'affiche pour choisir l'information que nous voulons récupérer via SNMP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Ce second menu doit comporter les informations suivantes<br><br>
	- Nom du système<br>
	- Taille Totale de la RAM<br>
	- Taille Utilisée de la RAM<br>
	- Taux ou pourcentage d'utilisation de la RAM<br>
	- Taille Totale du disque dur<br>
	- Taille Utilisée du disque dur<br>
	- Pourcentage d'utilisation du disque dur<br>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>

<font color="red">Instructions</font><br><br>
- A faire en Binôme<br>
- Accès Correct au premier menu (4 Points)<br>
- Accès Correct au second menu (4 Points)<br>
- Affichage des données Windows (5 points)<br>
- Affichage des données Linux (5 points)<br>
- Qualité du script, contrôles et innovations (2 Points)<br>
- A Présenter en salle<br>
- La présence de tout les membres du groupe est Obligatoire lors de la présentation<br>
- Soummettre le script sur <a target="_blank" href="http://moodle.ipnetuniversity.com/" >http://moodle.ipnetuniversity.com/</a><br>



<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exam=TP/06&mode=on">+ </a>Correction<BR>