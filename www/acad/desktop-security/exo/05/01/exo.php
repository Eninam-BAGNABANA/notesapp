<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCICE 1: Linux ssh Configuration</h3>

<ol>
<li>Installer sur VMWare Workstation 2 VM Linux RHEL8 (mode infrastruture sans GUI) et les nommer "rhclient" et "rhserver"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Addressez les 2 machines et les mettre en réseau (rhclient 192.168.1.10) (rhserver 192.168.1.70)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur "rhclient" créer les utilisateurs "sshclient1" et  "sshclient2" avec "user" comme mot de passe
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur "rhserver" créer les utilisateurs "sshadmin1" et  "sshadmin2" avec "admin" comme mot de passe
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis le compte "sshclient1" établir une connection ssh avec le compte "sshadmin1" puis quitter
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Depuis le compte "sshclient1" établir une connection ssh avec le compte "root" de la machine "rhserver" puis quitter
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer "rhserver" pour empêcher les connections ssh via le compte "root" puis retenter l'accès ci-dessus
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Sur "rhclient" accéder au compte "sshclient2" et configurer le ssh Key based Authentication  (Passphrase : sshkey)
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Envoyer la clef à "sshadmin2" puis Etablir la connection 
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Configurer "rhserver" pour empêcher les accès ssh avec les comptes non configurés en key basedAuthentication
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Etablir une connection depuis "sshclient1" avec le compte "sshadmin1" sur "rhserver"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Etablir une connection depuis "sshclient2" avec le compte "sshadmin2" sur "rhserver"
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=05/01/exo&mode=on">+ </a>Correction<BR>