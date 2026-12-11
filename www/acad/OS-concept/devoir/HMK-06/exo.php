<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Windows Case (GUI vs CLI)</h3>

Installer une VM Windows

<h4>Graphical User Interface Mode</h4>
<ol>
<li>Configurer statiquement l'adresse IP "10.0.0.10" masque = 255.255.255.0, Gateway = 10.0.0.254
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la liste des Processus
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la liste des services
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>

<h4>Command Line Interface Mode</h4>
<ol>
<li>Configurer statiquement l'adresse IP "10.0.0.15" masque = 255.255.255.0, Gateway = 10.0.0.254
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la liste des Processus depuis Powershell
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Afficher la liste des services
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
</ol>

Pour chacun des thèmes ci-dessous, Faire une présentation-illustration des fonctionnalités disponibles dans le système. Tout d'abord en GUI et ensuite en CLI (Command Prompt et Powershell).


<ol>
<li>Systèmes de fichiers, manipulation des fichiers (Copie, Suppression, Création, Navigation)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Permissions sur le système de fichiers
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Gestion des Processus
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Gestion des Services
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configuration du pare-feu
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configuration de l' antimalware
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Gestion des programmes utilisateurs
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Configuration réseau
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Gestion des périphériques
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Gestion des disques
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?dev=HMK-06/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>