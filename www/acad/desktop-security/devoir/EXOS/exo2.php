<?php if (isset($i)) ; else $i=1;  ?> 
<?php if (isset($mode)) ; else $mode="";  ?>


<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Sécurisation de l'accès distant  (5 Points)</h3>

<ol>
<li>La première fois qu'un utilisateur utilise ssh pour se connecter à un serveur particulier, la commande ssh stocke la clé publique du serveur dans un fichier. Donner le nom de ce fichier.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">~/.ssh/known_hosts</font><br><br>';     }   ?>
<li>Quelle action l’utilisateur doit mener au cas ou la clef publique est modifiée sur le serveur ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Donner le nom du fichier qui stocke la clef publique sur le serveur
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Quelle est l'importance de la configuration du « SSH Key-based Authentication »
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Citer les étapes de l’établissement d’une connexion « SSH Key-based Authentication »
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Quelle commande permet à l’utilisateur de générer ses clefs ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Dans quels fichiers par défaut sont stockés ses clefs privée et publique ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Citer 2 configurations importantes à faire sur un serveur SSH pour renforcer sa sécurité
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Le firewall "firewalld" est de type Zone-Based. Expliquez le concept de Zone-Based firewall.
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quel est le nom de la zone par défaut?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>