<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise : Configurations basiques</h3>

<ol>
<li>Muni d'un câble console accédez à la console d'un routeur depuis votre machine
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Renommer le routeur par "LAB-R1"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Protéger l'accès au mode privilege par le mot de passe secret "cisco"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer l'utilisateur "akofa" avec pour mot de passe "passakofa"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Créer l'utilisateur "anani" avec le privilege 15 et pour mot de passe "passananni"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer l'accès au line console 0 par le mot de passe "ccna"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer l'accès au line vty 0-5 par les comptes utilisateurs
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer l'interface f0/0 du routeur par l'adresse 192.168.1.1/24
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer la carte réseau de votre machine avec l'adresse 192.168.1.2/24
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Retirer le câble console et utiliser un câble croisé pour connecter votre ordinateur au routeur
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Accéder à la console du routeur via un client telnet (L'activer dans les fonctionnalités Windows) en utilisant le compte "akofa"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Quitter puis accéder en utilisant le compte "anani"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer le DHCP pour le réseau 192.168.1.0/24
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Supprimer la configuration statique de votre carte réseau et activer le DHCP
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Vérifier si vous avez recu dynamiquement la configuration de votre carte réseau
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<h4>Notation</h4>
Accéder au routeur via telnet avec le compte "anani"<br>
■ Accès direct au mode privilege (1 Point)<br>
■ Le routeur à été bien renommé (1 Point)<br><br>

Accéder au routeur via telnet avec le compte "akofa"<br>
■ Accès à la console (1 Point)<br><br>

Accéder au routeur via le cable console<br>
■ Accès à la console via le mot de passe (1 Point)<br><br>

Afficher la configuration de la carte réseau<br>
■ Adresse correcte recue via DHCP (1 Point)<br>

<hr><hr>
<a target="_blank" href ="index.php?dev=VOL-1/PRAC/TP-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>